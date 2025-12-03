"use client";
import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { loginSchema, type LoginFormData } from "@/lib/validations";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@/components/ui/card";
import { Label } from "@/components/ui/label";
import { useRouter } from "next/navigation";
import { useState } from "react";
import Link from "next/link";

export default function Home() {
  const router = useRouter();
  const [isLoading, setIsLoading] = useState(false);

  const {
    register,
    handleSubmit,
    formState: { errors },
    setError,
  } = useForm<LoginFormData>({
    resolver: zodResolver(loginSchema),
    defaultValues: {
      email: "",
      password: "",
    },
  });

  const onSubmit = async (data: LoginFormData) => {
    setIsLoading(true);

    try {
      console.log("Datos del login:", data);

      const response = await fetch("http://127.0.0.1:8000/login", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify(data),
      });

      console.log("Response status:", response.status);

      if (!response.ok) {
        const errorData = await response.json().catch(() => null);
        throw new Error(errorData?.message || "Credenciales inválidas");
      }

      const result = await response.json();
      console.log("Login exitoso:", result);

      router.push("/");
    } catch (error) {
      console.error("Error en login:", error);
      setError("root", {
        message:
          error instanceof Error
            ? error.message
            : "Credenciales inválidas. Por favor, intenta nuevamente.",
      });
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-grey flex items-center justify-center p-4">
      <Card className="w-full max-w-md shadow-2xl bg-darker-grey">
        <CardHeader className="text-center space-y-4">
          <CardTitle className="text-2xl font-bold text-white">
            Skin Diff
          </CardTitle>
          <CardDescription className="text-gray-400">
            Bienvenido - Inicia sesión en tu cuenta
          </CardDescription>
        </CardHeader>

        <CardContent>
          <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
            {/* Email Field */}
            <div className="space-y-2">
              <Label htmlFor="email" className="text-white">
                Email
              </Label>
              <Input
                id="email"
                type="email"
                placeholder="example@gmail.com"
                {...register("email")}
                className={`bg-darker-grey border-gray-700 text-white placeholder-gray-500 ${
                  errors.email ? "border-red-500" : ""
                }`}
              />
              {errors.email && (
                <p className="text-red-400 text-sm">{errors.email.message}</p>
              )}
            </div>

            {/* Password Field */}
            <div className="space-y-2">
              <Label htmlFor="password" className="text-white">
                Contraseña
              </Label>
              <Input
                id="password"
                type="password"
                placeholder="••••••••"
                {...register("password")}
                className={`bg-darker-grey border-gray-700 text-white placeholder-gray-500 ${
                  errors.password ? "border-red-500" : ""
                }`}
              />
              {errors.password && (
                <p className="text-red-400 text-sm">
                  {errors.password.message}
                </p>
              )}
            </div>

            {/* Error General */}
            {errors.root && (
              <div className="p-3 bg-red-900/50 border border-red-800 rounded-md">
                <p className="text-red-400 text-sm">{errors.root.message}</p>
              </div>
            )}
            <div className="text-center pt-4">
              <p className="text-gray-400">
                ¿No tienes cuenta?{" "}
                <Link
                  href="/register"
                  className="text-white hover:text-gray-300 underline transition-colors"
                >
                  Crea una aquí
                </Link>
              </p>
            </div>

            {/* Submit Button */}
            <Button
              type="submit"
              className="w-full bg-white text-black hover:bg-gray-200 font-mediums"
              disabled={isLoading}
            >
              {isLoading ? (
                <>
                  <div className="animate-spin rounded-full h-4 w-4 border-b-2 border-black mr-2"></div>
                  Iniciando sesión...
                </>
              ) : (
                "Iniciar Sesión"
              )}
            </Button>
          </form>
        </CardContent>
      </Card>
    </div>
  );
}
