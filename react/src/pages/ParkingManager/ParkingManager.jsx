import React, { useState, useEffect, useCallback } from "react";
import FloorBtn from "../../components/FloorBtn";
import SpotCard from "../../components/SpotCard";
import ParkingMessage from "../../components/ParkingMessage";
import "./ParkingManager.css";
import AuthService from "../../services/AuthService";
import "../../components/echo";

const BASE_URL = import.meta.env.VITE_API_BASE_URL || "http://localhost:80";

const FLOORS_FROM = (spots) =>
    [...new Set(spots.map((s) => s.floor_number))].sort((a, b) => a - b);

function floorName(n) {
    if (n === 0) return "Ground Floor";
    const suffixes = ["st", "nd", "rd"];
    return `${n}${suffixes[n - 1] || "th"} Floor`;
}

export default function ParkingManager({ date }) {
    const [spots, setSpots] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [message, setMessage] = useState(null);
    const [floorIdx, setFloorIdx] = useState(0);
    const [bookings, setBookings] = useState({});

    useEffect(() => {
        const channel = window.Echo.channel("parking").listen(
            "ParkingMessage",
            (e) => {
                console.log(e);
                setMessage(e.message);
                setTimeout(() => setMessage(null), 4000);
            },
        );

        return () => {
            channel.stopListening("ParkingMessage");
            echo.leaveChannel("parking");
        };
    }, []);

    // ── Fetch spots once
    useEffect(() => {
        const token = AuthService.getAuthToken();

        if (!token) {
            setError("User not authenticated");
            setLoading(false);
            return;
        }

        setLoading(true);
        setError(null);
        setFloorIdx(0);

        fetch(`${BASE_URL}/api/spots`, {
            headers: {
                Authorization: `Bearer ${token}`,
            },
        })
            .then((res) => {
                if (!res.ok) throw new Error(`Server error: ${res.status}`);
                return res.json();
            })
            .then((data) => {
                setSpots(data.data);
                setLoading(false);
            })
            .catch((err) => {
                setError(err.message);
                setLoading(false);
            });
    }, []);

    useEffect(() => {
        if (!spots.length) return; // wait for parking structure first
        const token = AuthService.getAuthToken();

        if (!token) {
            setError("User not authenticated");
            setLoading(false);
            return;
        }

        setLoading(true);

        fetch(`${BASE_URL}/api/parking-status?date=${date}`, {
            headers: { Authorization: `Bearer ${token}` },
        })
            .then((res) => res.json())
            .then((data) => {
                const map = {};
                data.data.forEach((s) => {
                    map[s.spot_id] = {
                        morning: s.slot_morning,
                        afternoon: s.slot_afternoon,
                        evening: s.slot_evening,
                    };
                });
                setSpotStatuses(map);
                setLoading(false);
            })
            .catch((err) => {
                setError(err.message);
                setLoading(false);
            });
    }, [date, spots.length]);

    const handleToggle = useCallback((spotId, slot) => {
        const key = `${spotId}_${slot}`;
        setBookings((prev) => ({
            ...prev,
            [key]: prev[key] === "booked" ? "available" : "booked",
        }));
    }, []);

    // ── Loading state ─────────────────────────────────────────────────────────
    if (loading) {
        return (
            <div className="park-state">
                <div className="park-spinner" />
                <p>Loading spots…</p>
            </div>
        );
    }

    // ── Error state ───────────────────────────────────────────────────────────
    if (error) {
        return (
            <div className="park-state park-state--error">
                <p>⚠️ Failed to load spots</p>
                <small>{error}</small>
            </div>
        );
    }

    const floors = FLOORS_FROM(spots);
    const currentFloor = floors[floorIdx];
    const spotsOnFloor = spots.filter((s) => s.floor_number === currentFloor);

    return (
        <div className="park-ui">
            {message && <ParkingMessage message={message} />}
            {/* Legend */}
            <div className="park-legend">
                <div className="park-legend-item">
                    <div className="park-legend-dot regular" /> Regular
                </div>
                <div className="park-legend-item">
                    <div className="park-legend-dot handicap" /> Handicap
                </div>
            </div>

            {/* Floor navigator */}
            <div className="park-floor-nav">
                <FloorBtn
                    onClick={() => setFloorIdx((i) => i - 1)}
                    disabled={floorIdx === 0}
                >
                    −
                </FloorBtn>

                <div className="park-floor-info">
                    <div className="park-floor-label">
                        {floorName(currentFloor)}
                    </div>
                    <div className="park-floor-sub">
                        Floor {currentFloor} · {spotsOnFloor.length} spots
                    </div>
                </div>

                <div className="park-floor-dots">
                    {floors.map((f) => (
                        <div
                            key={f}
                            className={`park-floor-dot ${f === currentFloor ? "active" : ""}`}
                        />
                    ))}
                </div>

                <FloorBtn
                    onClick={() => setFloorIdx((i) => i + 1)}
                    disabled={floorIdx === floors.length - 1}
                >
                    +
                </FloorBtn>
            </div>

            {/* Spots grid */}
            <div className="park-grid">
                {spotsOnFloor.length === 0 ? (
                    <div className="park-empty">No spots on this floor.</div>
                ) : (
                    spotsOnFloor.map((spot, i) => (
                        <SpotCard
                            key={spot.id}
                            spot={spot}
                            bookings={bookings}
                            onToggle={handleToggle}
                            animDelay={i * 0.05}
                        />
                    ))
                )}
            </div>
        </div>
    );
}
