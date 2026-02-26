import React, { useState, useEffect, useCallback } from "react";
import { useDispatch, useSelector } from "react-redux";
import FloorBtn from "../../components/FloorBtn";
import SpotCard from "../../components/SpotCard";
import "./ParkingManager.css";
import AuthService from "../../services/AuthService";
import "../../components/echo";
import { loadSpots } from "../../store/slices/spotSlice";
import useBookedSpots from "../../hooks/useBookedSpots";

const BASE_URL = import.meta.env.VITE_API_BASE_URL || "http://localhost:80";

const FLOORS_FROM = (spots) =>
    [...new Set(spots.map((s) => s.floor_number))].sort((a, b) => a - b);

function floorName(n) {
    if (n === 0) return "Ground Floor";
    const suffixes = ["st", "nd", "rd"];
    return `${n}${suffixes[n - 1] || "th"} Floor`;
}

export default function ParkingManager({ date }) {
    const dispatch = useDispatch();
    const spots = useSelector((state) => state.spots.spots);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [floorIdx, setFloorIdx] = useState(0);

    const { bookedSpots, getBookingsForSpot } = useBookedSpots({
        onLoadingChange: setLoading,
        onErrorChange: setError,
    });

    // ── Fetch spots once
    useEffect(() => {
        if (!spots || spots.length === 0) {
            dispatch(loadSpots());
        }
    }, []);

    // ── WebSocket — request statuses + listen for response + updates ──────────────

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
                            bookedSpot={getBookingsForSpot(spot.id, date)}
                            date={date}
                            animDelay={i * 0.05}
                        />
                    ))
                )}
            </div>
        </div>
    );
}
