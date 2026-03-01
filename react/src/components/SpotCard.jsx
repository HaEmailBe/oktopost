import React from "react";
import Bulb from "./Bulb";
import AuthService from "../services/AuthService";
import { message } from "antd";

const BASE_URL = import.meta.env.VITE_API_BASE_URL || "http://localhost:80";

const SLOTS = ["Morning", "Afternoon", "Evening"];

const SLOT_TIMES = {
    Morning: { start: "08:00:00", end: "11:59:00" },
    Afternoon: { start: "12:00:00", end: "15:59:00" },
    Evening: { start: "16:00:00", end: "20:00:00" },
};

export default function SpotCard({ spot, bookedSpot, date, animDelay }) {
    const [messageApi, contextHolder] = message.useMessage();
    const isHandicap = spot.type === "handicap";

    const handleBook = (slot) => {
        const token = AuthService.getAuthToken();
        const times = SLOT_TIMES[slot];

        fetch(`${BASE_URL}/api/reservations`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            },
            body: JSON.stringify({
                date,
                spot_id: spot.id,
                start_time: `${times.start}`,
                end_time: `${times.end}`,
            }),
        })
            .then((res) => {
                if (res.status === 409) {
                    return res.json().then((data) => {
                        messageApi.warning(data.message, 6);
                    });
                }

                if (!res.ok) throw new Error(`Server error: ${res.status}`);
                return res.json();
            })
            .then((data) => {
                if (data) messageApi.success(data.message, 6);
            })
            .catch((err) => {
                console.error("Reservation failed:", err);
                messageApi.error(err.message, 6);
            });
    };

    const handleComplete = (id) => {
        const token = AuthService.getAuthToken();

        fetch(`${BASE_URL}/api/reservations/${id}/complete`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            },
        })
            .then((res) => {
                if (!res.ok) {
                    return res.json().then((data) => {
                        throw new Error(
                            data.message || `Server error: ${res.status}`,
                        );
                    });
                }
                return res.json();
            })
            .then(() => messageApi.success("Reservation completed!", 6))
            .catch((err) => messageApi.error(`${err.message}`, 6));
    };

    return (
        <div
            className={`park-spot-card ${spot.type}`}
            style={{ animationDelay: `${animDelay}s` }}
        >
            {contextHolder}

            <div className={`park-spot-header ${spot.type}`}>
                <div>
                    <div className="park-spot-number">
                        {String(spot.spot_number).padStart(2, "0")}
                    </div>
                    <div className="park-spot-number-sub">Spot #</div>
                </div>
                <div className="park-spot-badge">
                    {isHandicap && (
                        <span className="park-handicap-icon">♿</span>
                    )}
                    {spot.type}
                </div>
            </div>

            <div className="park-divider" />

            <div className="park-slots">
                {SLOTS.map((slot) => {
                    const isBooked = Object.values(bookedSpot || {}).some(
                        (b) => b.timeSlot.toLowerCase() === slot.toLowerCase(),
                    );
                    return (
                        <div key={slot} className="park-slot-row">
                            <div className="park-slot-label">{slot}</div>
                            <div className="park-slot-bulbs">
                                <Bulb
                                    lit={!isBooked}
                                    color="green"
                                    tooltip={
                                        isBooked ? "Not Available" : "Book"
                                    }
                                    onClick={() =>
                                        !isBooked && handleBook(slot)
                                    }
                                />
                                <Bulb
                                    lit={isBooked}
                                    color="red"
                                    tooltip={
                                        isBooked ? "Complete" : "Not Available"
                                    }
                                    onClick={() => {
                                        console.log("booked", bookedSpot);
                                        const booking = Object.values(
                                            bookedSpot,
                                        ).find(
                                            (b) =>
                                                b.timeSlot.toLowerCase() ===
                                                slot.toLowerCase(),
                                        );
                                        if (isBooked && booking?.id) {
                                            handleComplete(booking.id);
                                        }
                                    }}
                                />
                            </div>
                        </div>
                    );
                })}
            </div>
        </div>
    );
}
