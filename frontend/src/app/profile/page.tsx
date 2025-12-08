"use client";

import { useAuth } from "@/app/context/AuthContext";
import { Button } from "@/components/ui/button";
import { useRouter } from "next/navigation";
import { useEffect, useState } from "react";

export default function ProfilePage() {
  const { user, logout, refreshUser } = useAuth();
  const router = useRouter();
  const [loading, setLoading] = useState(true);

  // Gradientes por calidad
  const rarityGradient: Record<string, string> = {
    Blue: "linear-gradient(135deg, #1a1a2e 0%, #162447 50%, #1f4068 100%)",
    Purple: "linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)",
    Pink: "linear-gradient(135deg, #6f1b91 0%, #9c4ca8 50%, #b374c4 100%)",
    Red: "linear-gradient(135deg, #900000 0%, #b22222 50%, #a00000 100%)",
  };

  // Refrescar usuario al montar solo una vez
  useEffect(() => {
    const loadUser = async () => {
      await refreshUser();
      setLoading(false);
    };
    loadUser();
  }, [refreshUser]);

  const handleLogout = () => {
    logout();
    router.push("/");
  };

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center text-white">
        <p>Cargando perfil...</p>
      </div>
    );
  }

  if (!user) {
    return (
      <div className="min-h-screen flex items-center justify-center text-white">
        <p>No estás logueado. Por favor, inicia sesión.</p>
      </div>
    );
  }

  const skins = user.skins ?? [];

  return (
    <div className="min-h-screen bg-grey flex flex-col items-center justify-start p-4 pt-10">
      <div className="bg-darker-grey p-6 rounded-xl shadow-2xl w-full max-w-md text-white mb-10">
        <h1 className="text-2xl font-bold mb-4">Perfil de Usuario</h1>

        <div className="mb-4 space-y-2">
          <p><strong>Nombre de usuario:</strong> {user.username}</p>
          <p><strong>Email:</strong> {user.email}</p>
          <p><strong>Dinero:</strong> {user.balance.toFixed(2)}€</p>
        </div>

        <Button
          onClick={handleLogout}
          className="w-full bg-red-600 hover:bg-red-700 hover:cursor-pointer"
        >
          Cerrar Sesión
        </Button>
      </div>

      <div className="flex flex-col items-center w-full">
        <h2 className="text-xl font-bold mb-2 text-white">Tus Armas</h2>
        {skins.length === 0 ? (
          <p className="text-gray-400">No tienes armas aún.</p>
        ) : (
          <div className="flex flex-wrap justify-center gap-4 py-2">
            {skins.map((skin) => (
              <div
                key={skin.id}
                className="w-45 p-2 rounded-lg flex flex-col items-center justify-center"
                style={{ background: rarityGradient[skin.quality] ?? "#333" }}
              >
                <img
                  src={skin.image}
                  alt={skin.name}
                  className="w-30 lg:w-35 object-contain"
                />
                <p className="text-white mt-2 text-center">{skin.name}</p>
                <p className="text-gray-400 text-sm text-center">{skin.weapon}</p>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
