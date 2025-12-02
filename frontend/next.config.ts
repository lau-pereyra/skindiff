import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  reactStrictMode: true, // opcional, pero recomendado
  images: {
    domains: [
      'community.akamai.steamstatic.com',
      'steamcdn-a.akamaihd.net',
      'steamcommunity-a.akamaihd.net'
    ],
  },
};

export default nextConfig;
