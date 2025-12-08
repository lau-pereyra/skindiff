"use client";

import { createContext, useContext, useState, ReactNode, useEffect, useCallback } from "react";

interface Skin {
  id: number;
  name: string;
  weapon: string;
  quality: string;
  image: string;
}

interface User {
  id: number;
  email: string;
  username: string;
  balance: number;
  roles: string[];
  skins?: Skin[];
}

interface AuthContextType {
  user: User | null;
  accessToken: string | null;
  login: (user: User, token: string) => void;
  logout: () => void;
  refreshUser: () => Promise<void>;
}

const AuthContext = createContext<AuthContextType | undefined>(undefined);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<User | null>(null);
  const [accessToken, setAccessToken] = useState<string | null>(null);

  // Cargar usuario del localStorage al montar
  useEffect(() => {
    const storedUser = localStorage.getItem("user");
    const storedToken = localStorage.getItem("accessToken");
    if (storedUser) setUser(JSON.parse(storedUser));
    if (storedToken) setAccessToken(storedToken);
  }, []);

  const login = (userData: User, token: string) => {
    setUser(userData);
    setAccessToken(token);
    localStorage.setItem("user", JSON.stringify(userData));
    localStorage.setItem("accessToken", token);
  };

  const logout = () => {
    localStorage.removeItem("accessToken");
    setUser(null);
    setAccessToken(null);
    localStorage.removeItem("user");
  };

  const refreshUser = useCallback(async () => {
    if (!user || !accessToken) return;

    try {
      const res = await fetch(`http://localhost:8000/api/user/${user.id}`, {
        headers: { Authorization: `Bearer ${accessToken}` },
      });
      if (!res.ok) throw new Error("No se pudo refrescar el usuario");

      const data: User = await res.json();

      // Solo actualizar si hubo cambio real
      const hasChanged =
        JSON.stringify(data) !== JSON.stringify(user);

      if (hasChanged) {
        setUser(data);
        localStorage.setItem("user", JSON.stringify(data));
      }
    } catch (err) {
      console.error("Error refrescando usuario", err);
    }
  }, [user, accessToken]);

  return (
    <AuthContext.Provider value={{ user, accessToken, login, logout, refreshUser }}>
      {children}
    </AuthContext.Provider>
  );
}

export const useAuth = () => {
  const context = useContext(AuthContext);
  if (!context) throw new Error("useAuth must be used within AuthProvider");
  return context;
};
