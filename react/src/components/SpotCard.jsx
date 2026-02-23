import React from "react";
import Bulb from "./Bulb";

const SLOTS = ["Morning", "Afternoon", "Evening"];

export default function SpotCard({ spot, bookings, onToggle, animDelay }) {
    const isHandicap = spot.type === "handicap";

    return (
        <div
            className={`park-spot-card ${spot.type}`}
            style={{ animationDelay: `${animDelay}s` }}
        >
            {isHandicap && <div className="park-handicap-icon">♿</div>}

            <div className="park-spot-header">
                <div>
                    <div className="park-spot-number">
                        {String(spot.spot_number).padStart(2, "0")}
                    </div>
                    <div className="park-spot-number-sub">Spot #</div>
                </div>
                <div className="park-spot-badge">{spot.type}</div>
            </div>

            <div className="park-divider" />

            <div className="park-slots">
                {SLOTS.map((slot) => {
                    const booked = bookings[`${spot.id}_${slot}`] === "booked";
                    return (
                        <div key={slot} className="park-slot-row">
                            <div className="park-slot-label">{slot}</div>
                            <div className="park-slot-bulbs">
                                <Bulb
                                    lit={!booked}
                                    color="green"
                                    tooltip="Available"
                                    onClick={() => onToggle(spot.id, slot)}
                                />
                                <Bulb
                                    lit={booked}
                                    color="red"
                                    tooltip="Booked"
                                    onClick={() => onToggle(spot.id, slot)}
                                />
                            </div>
                        </div>
                    );
                })}
            </div>
        </div>
    );
}
