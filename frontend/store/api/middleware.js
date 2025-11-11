import { isRejectedWithValue } from "@reduxjs/toolkit";
import { userLoggedOut } from "../features/auth/authSlice";
import { useRouter } from 'next/router';

/**
 * Log a warning and show a toast!
 */
export const rtkQueryErrorLogger = (api) => (next) => (action) => {
  // Check if action is a rejected action
  if (isRejectedWithValue(action)) {
    // Ensure the payload contains the status and it's 401
    const status = action.payload?.status;
    if (status === 401) {
      // Dispatch userLoggedOut action
      api.dispatch(userLoggedOut());

      // Clear any stored authentication data
      if (typeof window !== 'undefined') {
        localStorage.removeItem("auth");
        
        // Use Next.js Router for client-side navigation to /auth/signin
        const router = useRouter();
        router.push('/auth/signin'); // Redirect to the sign-in page
      }
    }
  }

  return next(action);
};
