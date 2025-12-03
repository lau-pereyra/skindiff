"use client";

import { useEffect, useState } from "react";
import CaseCard from "./CaseCard";
import { useRouter } from "next/navigation";

interface LootBox {
  id: number;
  name: string;
  price: string;
  image: string;
}

export default function CasesGrid() {
  const router = useRouter();
  const [cases, setCases] = useState<LootBox[]>([]);

  useEffect(() => {
    fetch("http://localhost:8000/api/lootbox")
      .then((res) => res.json())
      .then((data) => setCases(data))
      .catch((err) => console.error(err));
  }, []);

  const handleClick = (id: number) => {
    router.push(`/openCase/${id}`);
  };

  const rows = [cases.slice(0, 5), cases.slice(5, 10), cases.slice(10, 15)];

  return (
    <div className="flex flex-col gap-10 xl:w-full">
      {rows.map((row, rowIndex) => (
        <div key={rowIndex}>
          <h1 className="text-2xl md:text-4xl font-bold text-center my-5 tracking-wide uppercase bg-clip-text text-transparent bg-linear-to-r from-yellow-400 via-yellow-300 to-orange-400 drop-shadow-xl">
            Collection {rowIndex + 1}
          </h1>
          <div className="flex flex-wrap gap-3 justify-center | xl:w-full xl:flex-nowrap">
            {row.map((c) => (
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
