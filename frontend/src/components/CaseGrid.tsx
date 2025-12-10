"use client";

import { useEffect, useState } from "react";
import CaseCard from "./CaseCard";
import CaseGradient from "./CaseGradient";
import { useRouter } from "next/navigation";

interface LootBox {
  id: number;
  name: string;
  price: number;
  image: string;
  isFree: boolean;
}

export default function CasesGrid() {
  const router = useRouter();
  const [allCases, setAllCases] = useState<LootBox[]>([]);
  const [freeCases, setFreeCases] = useState<LootBox[]>([]);
  const [paidCases, setPaidCases] = useState<LootBox[]>([]);

  useEffect(() => {
    fetch("http://localhost:8000/api/lootbox")
      .then(res => res.json())
      .then((data: LootBox[]) => {
        setAllCases(data);
      })
      .catch(err => console.error(err));
  }, []);

  useEffect(() => {
    if (allCases.length === 0) return;

    const free = allCases.filter(box => box.price === 0 && box.name.includes("⭐"));
    const paid = allCases.filter(box => !(box.price === 0 && box.name.includes("⭐")));

    setFreeCases(free);
    setPaidCases(paid);
  }, [allCases]);

  const handleClick = (id: number) => {
    router.push(`/openCase/${id}`);
  };

  const rows = [
    paidCases.slice(0, 5),
    paidCases.slice(5, 10),
    paidCases.slice(10, 15),
  ];

  return (
    <div className="flex flex-col gap-10 xl:w-full">
      {/* Cajas gratis */}
      <section className="flex flex-col items-center gap-5 py-6">
        <h2 className="text-white uppercase text-2xl font-bold md:text-3xl lg:text-4xl">
          Cajas diarias
        </h2>
        <div className="flex flex-wrap justify-center gap-4 w-full">
          {freeCases.map(c => (
            <CaseGradient
              key={c.id}
              gradient={
                c.name === "⭐"
                  ? "linear-gradient(135deg, #1a1a2e 0%, #162447 50%, #1f4068 100%)"
                  : c.name === "⭐⭐"
                  ? "linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)"
                  : "linear-gradient(135deg, #900000 0%, #b22222 50%, #a00000 100%)"
              }
              titleBottom={c.name}
              centerImage="/images/logos/white-logo.png"
              onClick={() => handleClick(c.id)}
            />
          ))}
        </div>
      </section>

      {/* Cajas pagas */}
      {rows.map((row, rowIndex) => (
        <div key={rowIndex}>
          <h1 className="text-2xl md:text-4xl font-bold text-center my-5 tracking-wide uppercase bg-clip-text text-transparent bg-linear-to-r from-yellow-400 via-yellow-300 to-orange-400 drop-shadow-xl">
            Collection {rowIndex + 1}
          </h1>
          <div className="flex flex-wrap gap-3 justify-center xl:w-full xl:flex-nowrap">
            {row.map(c => (
              <div
                key={c.id}
                onClick={() => handleClick(c.id)}
                className="cursor-pointer flex-none w-[45%] md:w-[45%] xl:w-[19%]"
              >
                <CaseCard
                  background={c.image}
                  titleBottom={c.name}
                  titleTopRight={`${c.price}$`}
                />
              </div>
            ))}
          </div>
        </div>
      ))}
    </div>
  );
}
