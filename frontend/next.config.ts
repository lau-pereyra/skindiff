import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  reactStrictMode: true, // opcional, pero recomendado
  images: {
    domains: ['community.akamai.steamstatic.com'], // agrega tu dominio externo aquí
  },
};

export default nextConfig;
