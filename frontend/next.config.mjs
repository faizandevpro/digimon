import withPWAInit from "@ducanh2912/next-pwa";

const PWA_STATUS = "1"; // PWA_STATUS '1' is enabled, '0' is disabled

// Use the environment variable from .env.local
const environment = {
  BASE_URL: process.env.NEXT_PUBLIC_BASE_URL, // Access the environment variable for the API URL
  PWA: PWA_STATUS,
};

const withPWA = withPWAInit({
  dest: "public", // Destination for the service worker
  // Additional PWA configurations can be added here
});

const nextConfig = {
  env: environment, // Set the environment variables for the Next.js build
  // Other Next.js configurations can be added here
};

export default parseInt(PWA_STATUS) === 1 ? withPWA(nextConfig) : nextConfig;
