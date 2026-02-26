import { useState, useEffect, useCallback, useRef } from "react";
import AuthService from "../services/AuthService";
import "../components/echo";

const BASE_URL = import.meta.env.VITE_API_BASE_URL || "http://localhost:80";

export default function useBookedSpots({ onLoadingChange, onErrorChange }) {
    const [bookedSpots, setBookedSpots] = useState({});

    // Stable refs to avoid stale closures
    const onLoadingRef = useRef(onLoadingChange);
    const onErrorRef = useRef(onErrorChange);
    useEffect(() => {
        onLoadingRef.current = onLoadingChange;
    }, [onLoadingChange]);
    useEffect(() => {
        onErrorRef.current = onErrorChange;
    }, [onErrorChange]);

    useEffect(() => {
        const token = AuthService.getAuthToken();

        if (!token) {
            onErrorRef.current("User not authenticated");
            onLoadingRef.current(false);
            return;
        }

        onLoadingRef.current(true);

        const triggerLoad = () => {
            fetch(`${BASE_URL}/api/booked-spots/load`, {
                headers: { Authorization: `Bearer ${token}` },
            }).catch((err) => {
                onErrorRef.current(err.message);
                onLoadingRef.current(false);
            });
        };

        const handleConnectionError = (err) => {
            console.error("Echo connection error ❌", err);
            onErrorRef.current("WebSocket connection error");
            onLoadingRef.current(false);
        };

        // Register listener BEFORE triggering load
        const channel = window.Echo.channel("booked.spots");

        channel.listen(".load", (e) => {
            // console.log("Event Received (load):", e);
            if (!e.booked_spots || !Array.isArray(e.booked_spots)) {
                console.warn("Payload empty or invalid format", e);
                onLoadingRef.current(false);
                return;
            }

            const map = Object.fromEntries(
                e.booked_spots.map((bs) => [
                    bs.id,
                    {
                        id: bs.id,
                        spot_id: bs.spot_id,
                        date: new Date(bs.date).toLocaleDateString("en-CA"),
                        timeSlot: bs.time_slot,
                    },
                ]),
            );

            setBookedSpots(map);
            onLoadingRef.current(false);
        });

        channel.listen(".update", (e) => {
            console.log("Event Received (update):", e);
            if (e.action === "add") {
                setBookedSpots((prev) => ({
                    ...prev,
                    [e.id]: {
                        id: e.id,
                        spot_id: e.spot_id,
                        date: new Date(e.date).toLocaleDateString("en-CA"),
                        timeSlot: e.time_slot,
                    },
                }));
            } else if (e.action === "remove") {
                setBookedSpots((prev) => {
                    const next = { ...prev };
                    delete next[e.id];
                    return next;
                });
            }
        });

        window.Echo.connector.pusher.connection.bind(
            "error",
            handleConnectionError,
        );

        // Trigger AFTER listener is registered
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
            window.Echo.connector.pusher.connection.unbind(
                "connected",
                triggerLoad,
            );
            window.Echo.connector.pusher.connection.unbind(
                "error",
                handleConnectionError,
            );
            window.Echo.leaveChannel("booked.spots");
        };
    }, []);

    const getBookingsForSpot = useCallback(
        (spotId, date) => {
            const results = Object.values(bookedSpots).filter((b) => {
                // console.log("comparing", {
                //     b_spot_id: b.spot_id,
                //     spotId,
                //     b_date: b.date,
                //     date,
                //     spotMatch: b.spot_id === spotId,
                //     dateMatch: b.date === date,
                // });
                return b.spot_id === spotId && b.date === date;
            });
            // console.log("getBookingsForSpot", { spotId, date, results });
            return results;
        },
        [bookedSpots],
    );

    return { bookedSpots, getBookingsForSpot };
}
