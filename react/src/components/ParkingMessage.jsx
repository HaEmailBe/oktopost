import React from "react";

export default function ParkingMessage({ message }) {
    if (!message) return null;

    return <div className="park-message">📢 {message}</div>;
}
