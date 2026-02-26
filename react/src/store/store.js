import { configureStore } from "@reduxjs/toolkit";
import spotsReducer from "./slices/spotSlice";

export const store = configureStore({
    reducer: {
        spots: spotsReducer,
    },
});
