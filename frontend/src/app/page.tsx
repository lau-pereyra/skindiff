"use client";

import WinnersCarrousel from "@/components/WinnersCarrousel";
import CasesGrid from "@/components/CaseGrid";
import Link from "next/link";

export default function Home() {
  return (
    <main>
      <WinnersCarrousel/>
      <CasesGrid/>
    </main>
  );
}
