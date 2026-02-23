import React from "react";

export default function FloorBtn({ children, onClick, disabled }) {
    return (
        <button
            className="park-floor-btn"
            onClick={onClick}
            disabled={disabled}
        >
            {children}
        </button>
    );
}
