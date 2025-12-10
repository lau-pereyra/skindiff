"use client";
import Link from "next/link";
import { Repeat, PackagePlus, Gift } from "lucide-react";
import { usePathname } from "next/navigation";
export default function BottomNavbar() {
  const pathname = usePathname();
  const isActive = (href: string) => pathname === href;
  return (
    <nav className="fixed bottom-0 left-0 w-full z-10 bg-grey xl:hidden">
      
      <div className="container mx-auto flex justify-center items-center py-3 px-4">
        <Link href="/makeCase" className="flex flex-col items-center">
          
          <PackagePlus
            className={`size-6 ${
              isActive("/makeCase") ? "colour-yellow" : "colour-white"
            } lg:size-7`}
          />
          <span
            className={`${
              isActive("/makeCase") ? "colour-yellow" : "colour-white"
            } lg:text-xl`}
          >
            Crear Cajas
          </span>
        </Link>
      </div>
    </nav>
  );
}
