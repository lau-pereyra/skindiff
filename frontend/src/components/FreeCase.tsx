"use client";

import CaseGradient from "@/components/CaseGradient";
import { useRouter } from "next/navigation";

interface FreeLootBox {
  id: number;
  gradient: string;
  titleBottom: string;
}

export default function FreeCase() {
  const router = useRouter();

  const freeCases: FreeLootBox[] = [
    { id: 1, gradient: "linear-gradient(135deg, #1a1a2e 0%, #162447 50%, #1f4068 100%)", titleBottom: "⭐" },
    { id: 2, gradient: "linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)", titleBottom: "⭐⭐" },
    { id: 3, gradient: "linear-gradient(135deg, #900000 0%, #b22222 50%, #a00000 100%)", titleBottom: "⭐⭐⭐" },
  ];

  const handleClick = (id: number) => {
    router.push(`/openCase/${id}`);
  };

  return (
    <div className="flex flex-col gap-10 xl:gap-14 py-6">
      <section className="flex flex-col items-center gap-5">
        <h2 className="text-white uppercase text-2xl font-bold md:text-3xl lg:text-4xl">Cajas diarias</h2>
        <div className="flex flex-wrap justify-center gap-4 w-full">
          {freeCases.map((c) => (
            <CaseGradient
              key={c.id}
              gradient={c.gradient}
              titleBottom={c.titleBottom}
              centerImage="/images/logos/white-logo.png"
              onClick={() => handleClick(c.id)}
            />
          ))}
        </div>
      </section>
    </div>
  );
}
