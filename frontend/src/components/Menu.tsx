"use client";

import { Sheet, SheetContent, SheetTrigger } from "@/components/ui/sheet";
import { Menu } from "lucide-react";

export default function MobileMenu() {
  return (
    <Sheet>
      <SheetTrigger className="p-2">
        <Menu className="w-6 h-6" />
      </SheetTrigger>

      <SheetContent side="left" className="p-4">
        <nav className="flex flex-col gap-4">
          <a href="/" className="text-lg">Se vera lo que hacemos</a>
        </nav>
      </SheetContent>
    </Sheet>
  );
}
