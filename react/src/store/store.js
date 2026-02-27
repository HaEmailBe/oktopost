import { configureStore } from "@reduxjs/toolkit";
import spotsReducer from "./slices/spotSlice";
import bookedSpotsReducer from "./slices/bookedSpotsSlice";

export const store = configureStore({
    reducer: {
        spots: spotsReducer,
        bookedSpots: spotsReducer,
        bookedSpots: bookedSpotsReducer,
    },
});
