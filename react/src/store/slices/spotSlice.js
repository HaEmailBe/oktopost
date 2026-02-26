import { createSlice } from "@reduxjs/toolkit";
import AuthService from "../../services/AuthService";

const BASE_URL = import.meta.env.VITE_API_BASE_URL || "http://localhost:80";

const initialState = {
    spots: [],
};

const spotsSlice = createSlice({
    name: "auth",
    initialState,
    reducers: {
        setSpots: (state, action) => {
            state.spots = action.payload;
        },
        clearSpots: (state) => {
            state.spots = [];
        },
    },
});

export const { setSpots, clearSpots } = spotsSlice.actions;
export default spotsSlice.reducer;

export const loadSpots = () => async (dispatch) => {
    const token = AuthService.getAuthToken();
    if (!token) return;

    const res = await fetch(`${BASE_URL}/api/spots`, {
        headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
        },
    });

    if (!res.ok) throw new Error(`Server error: ${res.status}`);

    const data = await res.json();
    dispatch(setSpots(data.data));
};
