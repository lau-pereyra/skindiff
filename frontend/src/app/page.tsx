"use client";

import WinnersCarrousel from "@/components/WinnersCarrousel";
import CasesGrid from "@/components/CaseGrid";
import Link from "next/link";

export default function Home() {
  return (
    <main>
      <Link
  href="/openCase"
  className="block text-center mt-4 mb-4 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md w-fit mx-auto"
>
  Abrir Caja
</Link>

      <WinnersCarrousel/>
      <CasesGrid/>
      <CasesGrid/>
    </main>
  );
}
