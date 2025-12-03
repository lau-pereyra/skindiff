'use client';
import { useForm } from "react-hook-form";
import { zodResolver } from '@hookform/resolvers/zod';
import { registerSchema, type RegisterFormData } from "@/lib/validations";
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { useRouter } from 'next/navigation';
import { useState } from 'react';
import Link from 'next/link';

export default function Register() {
  const router = useRouter();
  const [isLoading, setIsLoading] = useState(false);

  const { register, handleSubmit, formState: { errors }, setError } = useForm<RegisterFormData>({
    resolver: zodResolver(registerSchema),
    defaultValues: { name: '', email: '', password: '', confirmPassword: '' },
  });

  const onSubmit = async (data: RegisterFormData) => {
    setIsLoading(true);
    try {
      const response = await fetch('http://127.0.0.1:8000/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ name: data.name, email: data.email, password: data.password }),
      });

      if (!response.ok) {
        const errorData = await response.json().catch(() => null);
        throw new Error(errorData?.message || 'Error en el registro');
      }

      const result = await response.json();
      if (result.token) localStorage.setItem('token', result.token);

      router.push('/login');
    } catch (error) {
      setError('root', { message: error instanceof Error ? error.message : 'Error en el registro. Intenta nuevamente.' });
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-grey flex items-center justify-center p-4">
      <Card className="w-full max-w-md shadow-2xl bg-darker-grey">
        <CardHeader className="text-center space-y-4">
          <CardTitle className="text-2xl font-bold text-white">Skin Diff</CardTitle>
          <CardDescription className="text-gray-400">Crear nueva cuenta</CardDescription>
        </CardHeader>
        <CardContent>
          <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
            <div className="space-y-2">
              <Label htmlFor="name" className="text-white">Nombre Completo</Label>
              <Input {...register('name')} id="name" type="text" placeholder="Juan Pérez"
                className={`bg-darker-grey border-gray-700 text-white placeholder-gray-500 ${errors.name ? 'border-red-500' : ''}`} />
              {errors.name && <p className="text-red-400 text-sm">{errors.name.message}</p>}
            </div>

            <div className="space-y-2">
              <Label htmlFor="email" className="text-white">Email</Label>
              <Input {...register('email')} id="email" type="email" placeholder="usuario@ejemplo.com"
                className={`bg-darker-grey border-gray-700 text-white placeholder-gray-500 ${errors.email ? 'border-red-500' : ''}`} />
              {errors.email && <p className="text-red-400 text-sm">{errors.email.message}</p>}
            </div>

            <div className="space-y-2">
              <Label htmlFor="password" className="text-white">Contraseña</Label>
              <Input {...register('password')} id="password" type="password" placeholder="••••••••"
                className={`bg-darker-grey border-gray-700 text-white placeholder-gray-500 ${errors.password ? 'border-red-500' : ''}`} />
              {errors.password && <p className="text-red-400 text-sm">{errors.password.message}</p>}
            </div>

            <div className="space-y-2">
              <Label htmlFor="confirmPassword" className="text-white">Confirmar Contraseña</Label>
              <Input {...register('confirmPassword')} id="confirmPassword" type="password" placeholder="••••••••"
                className={`bg-darker-grey border-gray-700 text-white placeholder-gray-500 ${errors.confirmPassword ? 'border-red-500' : ''}`} />
              {errors.confirmPassword && <p className="text-red-400 text-sm">{errors.confirmPassword.message}</p>}
            </div>

            {errors.root && <div className="p-3 bg-red-900/50 border border-red-800 rounded-md">
              <p className="text-red-400 text-sm">{errors.root.message}</p>
            </div>}

            <Button type="submit" className="w-full bg-white text-black hover:bg-gray-200 font-medium" disabled={isLoading}>
              {isLoading ? <> <div className="animate-spin rounded-full h-4 w-4 border-b-2 border-black mr-2"></div> Creando cuenta... </> : 'Crear Cuenta'}
            </Button>

            <div className="text-center pt-4">
              <p className="text-gray-400">
                ¿Ya tienes cuenta?{' '}
                <Link href="/login" className="text-white hover:text-gray-300 underline transition-colors">Inicia sesión aquí</Link>
              </p>
            </div>

          </form>
        </CardContent>
      </Card>
    </div>
  );
}