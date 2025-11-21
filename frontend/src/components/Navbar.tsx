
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
import { Package, Repeat, PlusCircle, Gift } from "lucide-react";
import { usePathname } from "next/navigation";
import BottomNavbar from "./BottomNavbar";

export default function Navbar() {
    const pathname = usePathname();
  
    const isActive = (href: string) => pathname === href;
  return (
    <header className="w-full bg-grey">
      <div className="container mx-auto flex h-20 items-center justify-between px-4">
        
        <Link href="/" className="flex items-center gap-2">
          <Image
            src="/images/white-logo.png"
            alt="Logo"
            width={90}
            height={90}
            priority
          />
        </Link>
      <div className="container mx-auto xl:flex justify-center items-center py-3 px-4 gap-12 hidden">

        <Link href="/free" className="flex flex-col items-center">
          <Gift className={`size-6 ${isActive("/free") ? "colour-yellow" : "colour-white"}`} />
          <span className={`${isActive("/free") ? "colour-yellow" : "colour-white"}`}>Gratis</span>
        </Link>
        
        <Link href="/cases" className="flex flex-col items-center">
          <Package className={`size-6 ${isActive("/cases") ? "colour-yellow" : "colour-white"}`} />
          <span className={`${isActive("/cases") ? "colour-yellow" : "colour-white"}`}>Cajas</span>
        </Link>

        <Link href="/trade" className="flex flex-col items-center">
          <Repeat className={`size-6 ${isActive("/trade") ? "colour-yellow" : "colour-white"}`} />
          <span className={`${isActive("/trade") ? "colour-yellow" : "colour-white"}`}>Intercambiar</span>
        </Link>

        <Link href="/makeCase" className="flex flex-col items-center">
          <PlusCircle className={`size-6 ${isActive("/makeCase") ? "colour-yellow" : "colour-white"}`} />
          <span className={`${isActive("/makeCase") ? "colour-yellow" : "colour-white"}`}>Crear Cajas</span>
        </Link>
        
      </div>
        <NavigationMenu>
          <NavigationMenuList className="flex gap-4">

            <NavigationMenuItem>
              <NavigationMenuLink asChild>
                <Link href="/wallet">
              <Wallet className={`size-6 ${isActive("/wallet") ? "colour-yellow" : "colour-white"}`} />
                </Link>
              </NavigationMenuLink>
            </NavigationMenuItem>

            <NavigationMenuItem>
              <NavigationMenuLink asChild>
                <Link href="/settings">
              <Settings className={`size-6 ${isActive("/settings") ? "colour-yellow" : "colour-white"}`} />
                </Link>
              </NavigationMenuLink>
            </NavigationMenuItem>

            <NavigationMenuItem>
              <NavigationMenuLink asChild>
                <Link href="/user">
              <User className={`size-6 ${isActive("/user") ? "colour-yellow" : "colour-white"}`} />
                </Link>
              </NavigationMenuLink>
            </NavigationMenuItem>

          </NavigationMenuList>
        </NavigationMenu>
      </div>
    </header>
  );
}

// "use client";
// import {
//   NavigationMenu,
//   NavigationMenuList,
//   NavigationMenuItem,
//   NavigationMenuLink,
// } from "@/components/ui/navigation-menu";
// import Link from "next/link";
// import Image from "next/image";
// import { Wallet, Settings, User } from "lucide-react";

// export default function Navbar() {
//   return (
//     <header className="w-full bg-grey">
//       <div className="container mx-auto flex h-20 items-center justify-between px-4">
        
//         <Link href="/" className="flex items-center gap-2">
//           <Image
//             src="/images/white-logo.png"
//             alt="Logo"
//             width={90}
//             height={90}
//             priority
//           />
//         </Link>
//         <NavigationMenu>
//           <NavigationMenuList className="flex gap-4">

//             <NavigationMenuItem>
//               <NavigationMenuLink asChild>
//                 <Link href="/">
//               <Wallet className="colour-white size-6" />
//                 </Link>
//               </NavigationMenuLink>
//             </NavigationMenuItem>

//             <NavigationMenuItem>
//               <NavigationMenuLink asChild>
//                 <Link href="/">
//               <Settings className="colour-white size-6" />
//                 </Link>
//               </NavigationMenuLink>
//             </NavigationMenuItem>

//             <NavigationMenuItem>
//               <NavigationMenuLink asChild>
//                 <Link href="/">
//               <User className="colour-white size-6" />
//                 </Link>
//               </NavigationMenuLink>
//             </NavigationMenuItem>

//           </NavigationMenuList>
//         </NavigationMenu>
//       </div>
//     </header>
//   );
// }
