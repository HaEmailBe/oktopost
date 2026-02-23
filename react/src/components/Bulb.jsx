import React from "react";

export default function Bulb({ lit, color, onClick, tooltip }) {
    return (
        <div className={`park-bulb ${lit ? color : "off"}`} onClick={onClick}>
            <span className="park-bulb-tooltip">{tooltip}</span>
        </div>
    );
}
