import { useState, useEffect } from "react";
import AuthService from "../services/AuthService";
import "../components/echo";

const BASE_URL = import.meta.env.VITE_API_BASE_URL || "http://localhost:80";

export default function useBookedSpots({ onLoadingChange, onErrorChange }) {
    const [bookedSpots, setBookedSpots] = useState({});

    useEffect(() => {
        const token = AuthService.getAuthToken();

        if (!token) {
            onErrorChange("User not authenticated");
            onLoadingChange(false);
            return;
        }

        onLoadingChange(true);
        setBookedSpots({});

        const channel = window.Echo.channel("booked.spots");

        window.Echo.connector.pusher.connection.bind("error", (err) => {
            console.error("Echo connection error ❌", err);
            onErrorChange("WebSocket connection error");
            onLoadingChange(false);
        });

        channel.listen(".load", (e) => {
            console.log("load event received:", e);
            if (!e.booked_spots) {
                console.error("booked_spots missing from payload:", e);
                onLoadingChange(false);
                return;
            }
            const map = Object.fromEntries(
                e.booked_spots.map((bs) => [
                    bs.id,
                    {
                        id: bs.id,
                        spot_id: bs.spot_id,
                        date: bs.date,
                        timeSlot: bs.time_slot,
                    },
                ]),
            );

            console.log("final map:", map);
            setBookedSpots(map);
            onLoadingChange(false);
        });

        channel.listen(".update", (e) => {
            if (e.action === "created") {
                setBooedSpots((prev) => ({
                    ...prev,
                    [e.id]: {
                        id: e.id,
                        spot_id: e.spot_id,
                        date: e.date,
                        timeSlot: e.time_slot,
                    },
                }));
            } else if (e.action === "deleted") {
                setBooedSpots((prev) => {
                    const next = { ...prev };
                    delete next[e.id];
                    return next;
                });
            }
        });

        // Only trigger the server broadcast once Echo is connected
        const triggerLoad = () => {
            fetch(`${BASE_URL}/api/booked-spots/load`, {
                headers: { Authorization: `Bearer ${token}` },
            }).catch((err) => {
                onErrorChange(err.message);
                onLoadingChange(false);
            });
        };

        const state = window.Echo.connector.pusher.connection.state;
        if (state === "connected") {
            triggerLoad();
        } else {
            window.Echo.connector.pusher.connection.bind(
                "connected",
                triggerLoad,
            );
        }

        return () => {
            channel.stopListening(".load");
            channel.stopListening(".update");
            window.Echo.connector.pusher.connection.unbind(
                "connected",
                triggerLoad,
            );
            window.Echo.leaveChannel("booked.spots");
        };
    }, []);
    const getBookingsForSpot = (spotId) =>
        Object.values(bookedSpots).filter((b) => b.spot_id === spotId);
    return { bookedSpots, getBookingsForSpot };
}
