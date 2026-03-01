import { createSlice } from "@reduxjs/toolkit";

const initialState = {};

const bookedSpotsSlice = createSlice({
    name: "bookedSpots",
    initialState,
    reducers: {
        setBookedSpots: (state, action) => action.payload,
        addBookedSpot: (state, action) => {
            state[action.payload.id] = action.payload;
        },
        removeBookedSpot: (state, action) => {
            delete state[action.payload];
        },
        clearBookedSpots: () => ({}),
    },
});

export const {
    setBookedSpots,
    addBookedSpot,
    removeBookedSpot,
    clearBookedSpots,
} = bookedSpotsSlice.actions;
export default bookedSpotsSlice.reducer;
