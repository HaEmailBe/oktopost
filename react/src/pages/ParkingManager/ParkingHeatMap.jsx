import { Heatmap } from "@ant-design/plots";
import React, { useState, useEffect } from "react";
import { DatePicker } from "antd";
import AuthService from "../../services/AuthService";
import "antd/dist/reset.css";
import { useSelector } from "react-redux";

const { RangePicker } = DatePicker;

const BASE_URL = import.meta.env.VITE_API_BASE_URL || "http://localhost:80";

export default function ParkingHeatMap() {
    const bookedSpots = useSelector((state) => state.bookedSpots);
    const [dates, setDates] = useState([null, null]);
    const [data, setData] = useState([]);
    const [size, setSize] = useState("middle");

    const buildUrl = () => {
        let url = `${BASE_URL}/api/booked-spots/analytics?type=heatMap`;
        if (dates[0]) url += `&from_date=${dates[0].format("YYYY-MM-DD")}`;
        if (dates[1]) url += `&to_date=${dates[1].format("YYYY-MM-DD")}`;
        return url;
    };

    useEffect(() => {
        const token = AuthService.getAuthToken(); // get fresh token each time
        fetch(buildUrl(), {
            method: "GET",
            headers: {
                Authorization: `Bearer ${token}`,
                "Content-Type": "application/json",
            },
        })
            .then((res) => {
                if (!res.ok) throw new Error(`HTTP error: ${res.status}`);
                return res.json();
            })
            .then((data) => {
                const sortedData = [...data].sort((a, b) => {
                    if (a.date !== b.date) return a.date.localeCompare(b.date);
                    return Number(b.floor) - Number(a.floor);
                });
                setData(sortedData);
            })
            .catch((err) => console.error("Fetch error:", err));
    }, [dates, bookedSpots]);

    const floorOrder = [...new Set(data.map((d) => d.floor))].sort(
        (a, b) => Number(b) - Number(a),
    );

    const config = {
        height: 300,
        autoFit: false,
        data: data,
        xField: "date",
        yField: "floor",
        colorField: "value",
        mark: "cell",
        scale: {
            y: { domain: floorOrder }, // ← array of strings, not full data
            color: {
                range: ["#26d9d6", "#2632d9"],
            },
        },
        style: { inset: 0.5 },
        legend: {},
        axis: {
            x: { title: "Date" },
            y: { title: "Floor" },
        },
        tooltip: {
            title: "date",
            items: [
                { field: "morning", name: "Morning" },
                { field: "afternoon", name: "Afternoon" },
                { field: "evening", name: "Evening" },
                { field: "value", name: "Total" },
            ],
        },
    };

    if (!data || data.length === 0) return <div>Loading...</div>;

    return (
        <div
            style={{
                fontFamily:
                    '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
                fontSize: "14px",
                lineHeight: "1.5714",
                color: "rgba(0, 0, 0, 0.88)",
            }}
        >
            <RangePicker
                size={size}
                onChange={(values) => setDates(values ? values : [null, null])}
            />
            <Heatmap {...config} />
        </div>
    );
}
