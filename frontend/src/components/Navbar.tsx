"use client";
import {
  NavigationMenu,
  NavigationMenuList,
  NavigationMenuItem,
  NavigationMenuLink,
} from "@/components/ui/navigation-menu";
import Link from "next/link";
import Image from "next/image";
import { Wallet, Settings, User } from "lucide-react";
import { Repeat, PackagePlus, Gift } from "lucide-react";
import { usePathname } from "next/navigation";
export default function Navbar() {
  const pathname = usePathname();
  const isActive = (href: string) => pathname === href;
  return (
    <header className="w-full bg-darker-grey">
      
      <div className="container mx-auto flex h-20 items-center justify-between px-4">
        
        <Link href="/" className="flex items-center gap-2">
          
          <Image
            src="/images/logos/white-logo.png"
            alt="Logo"
            width={90}
            height={90}
            priority
          />
        </Link>
        <div className="container mx-auto xl:flex justify-center items-center py-3 px-4 gap-12 hidden">
          
          <Link href="/free" className="flex flex-col items-center">
            
            <Gift
              className={`size-6 ${
                isActive("/free") ? "colour-yellow" : "colour-white"
              }`}
            />
            <span
              className={`${
                isActive("/free") ? "colour-yellow" : "colour-white"}`}>
              Gratis
            </span>
          </Link>
          <Link href="/trade" className="flex flex-col items-center">
            
            <Repeat
              className={`size-6 ${
                isActive("/trade") ? "colour-yellow" : "colour-white"
              }`}
            />
            <span
              className={`${
                isActive("/trade") ? "colour-yellow" : "colour-white"
              }`}
            >
              Intercambiar
            </span>
          </Link>
          <Link href="/makeCase" className="flex flex-col items-center">
            
            <PackagePlus
              className={`size-6 ${
                isActive("/makeCase") ? "colour-yellow" : "colour-white"
              }`}
            />
            <span
              className={`${
                isActive("/makeCase") ? "colour-yellow" : "colour-white"
              }`}
            >
              Crear Cajas
            </span>
          </Link>
        </div>
        <NavigationMenu>
          
          <NavigationMenuList className="flex gap-4">
            
            <NavigationMenuItem>
              
              <NavigationMenuLink asChild>
                
                <Link href="/wallet">
                  
                  <Wallet
                    className={`size-6 ${
                      isActive("/wallet") ? "colour-yellow" : "colour-white"
                    } lg:size-7`}
                  />
                </Link>
              </NavigationMenuLink>
            </NavigationMenuItem>
            <NavigationMenuItem>
              
              <NavigationMenuLink asChild>
                
                <Link href="/settings">
                  
                  <Settings
                    className={`size-6 ${
                      isActive("/settings") ? "colour-yellow" : "colour-white"
                    } lg:size-7`}
                  />
                </Link>
              </NavigationMenuLink>
            </NavigationMenuItem>
            <NavigationMenuItem>
              
              <NavigationMenuLink asChild>
                
                <Link href="/login">
                  
                  <User
                    className={`size-6 ${
                      isActive("/login") ? "colour-yellow" : "colour-white"
                    } lg:size-7`}
                  />
                </Link>
              </NavigationMenuLink>
            </NavigationMenuItem>
          </NavigationMenuList>
        </NavigationMenu>
      </div>
    </header>
  );
}