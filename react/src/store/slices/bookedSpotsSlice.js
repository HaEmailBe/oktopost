import { createSlice } from "@reduxjs/toolkit";

const initialState = {
    bookedSpots: [],
};

const bookedSpotsSlice = createSlice({
    name: "bookedSpots",
    initialState: {},
    reducers: {
        setBookedSpots: (state, action) => action.payload,
        clearBookedSpots: () => ({}),
    },
});

export const { setBookedSpots, clearBookedSpots } = bookedSpotsSlice.actions;
export default bookedSpotsSlice.reducer;
