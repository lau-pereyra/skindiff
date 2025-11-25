"use client";
import { useState } from "react";
import Image from "next/image";
import SkinFilter from "@/components/SkinFilter";
interface Skin {
  src: string;
  name: string;
  category: "blue" | "purple" | "pink" | "red";
}
export default function MakeCasePage() {
  const allSkins: Skin[] = [
    { src: "/images/logos/white-logo.png", name: "Lautaro", category: "blue" },
    {
      src: "/images/logos/white-logo.png",
      name: "Laureano",
      category: "purple",
    },
    { src: "/images/logos/white-logo.png", name: "Lauti", category: "pink" },
    { src: "/images/logos/white-logo.png", name: "Skin 4", category: "red" },
    { src: "/images/logos/white-logo.png", name: "Skin 5", category: "blue" },
    { src: "/images/logos/white-logo.png", name: "Skin 6", category: "purple" },
    { src: "/images/logos/white-logo.png", name: "Skin 7", category: "pink" },
    { src: "/images/logos/white-logo.png", name: "Skin 8", category: "red" },
    { src: "/images/logos/white-logo.png", name: "Skin 9", category: "red" },
    { src: "/images/logos/white-logo.png", name: "Skin 10", category: "red" },
  ];
  const [selectedSkins, setSelectedSkins] = useState<Skin[]>([]);
  const [filteredSkins, setFilteredSkins] = useState<Skin[]>(allSkins);
  const [caseName, setCaseName] = useState("");
  const [selectedBox, setSelectedBox] = useState<number | null>(null);
  const handleSelectSkin = (skin: Skin) => {
    setSelectedSkins((prev) => [...prev, skin]);
  };
  const handleRemoveSkin = (indexToRemove: number) => {
    setSelectedSkins((prev) => prev.filter((_, i) => i !== indexToRemove));
  };
  const handleBoxSelect = (index: number) => {
    setSelectedBox(index);
  };
  return (
    <div className="flex flex-col xl:items-center xl:gap-6 xl:p-4 xl:justify-center xl:h-screen">
      {" "}
      <div className="flex xl:gap-6 xl:w-7xl">
        {" "}
        <div className="flex flex-col gap-4 w-110">
          {" "}
          <input
            type="text"
            placeholder="Nombre de la caja"
            value={caseName}
            onChange={(e) => setCaseName(e.target.value)}
            className="px-3 py-2 rounded-md border border-neutral-700 bg-neutral-800 text-white w-full"
          />{" "}
          <div className="flex gap-3">
            {" "}
            {[0, 1, 2].map((index) => (
              <div
                key={index}
                className={`cursor-pointer border-2 rounded-md overflow-hidden ${
                  selectedBox === index
                    ? "border-blue-500"
                    : "border-transparent"
                }`}
                onClick={() => handleBoxSelect(index)}
              >
                {" "}
                <Image
                  src="/images/cases/messi_resized.jpg"
                  alt={`Caja ${index + 1}`}
                  width={1280}
                  height={720}
                  className="w-100 h-85 object-cover"
                />{" "}
              </div>
            ))}{" "}
          </div>{" "}
        </div>{" "}
        <div className="flex flex-col xl:gap-3 xl:flex-1">
          {" "}
          <div className="bg-neutral-800 xl:p-4 rounded-md text-center text-white flex flex-wrap xl:justify-center xl:items-center xl:gap-2 xl:h-100">
            {" "}
            {selectedSkins.length === 0 && (
              <p className="text-neutral-400 text-sm">
                {" "}
                No hay skins seleccionadas{" "}
              </p>
            )}{" "}
            {selectedSkins.map((skin, index) => (
              <div
                key={index}
                className="cursor-pointer"
                onClick={() => handleRemoveSkin(index)}
              >
                {" "}
                <Image
                  src={skin.src}
                  alt={skin.name}
                  width={150}
                  height={150}
                  className="rounded-md border border-neutral-700 flex-none"
                />{" "}
              </div>
            ))}{" "}
          </div>{" "}
          <button className="bg-blue-600 text-white px-6 py-2 rounded-md font-semibold hover:cursor-pointer hover:bg-blue-700 transition w-fit self-center">
            {" "}
            Crear Case{" "}
          </button>{" "}
        </div>{" "}
        {/* Panel derecho: nombre de la caja y selección de cajas */}{" "}
      </div>{" "}
      {/* Filtro */}{" "}
      <SkinFilter
        onFilter={(name, category) => {
          const filtered = allSkins.filter((skin) => {
            const matchesName = skin.name
              .toLowerCase()
              .includes(name.toLowerCase());
            const matchesCategory =
              category && category !== "all"
                ? skin.category === category
                : true;
            return matchesName && matchesCategory;
          });
          setFilteredSkins(filtered);
        }}
      />{" "}
      {/* Skins filtradas */}{" "}
      <div className="flex flex-wrap justify-center gap-3 w-4xl">
        {" "}
        {filteredSkins.map((skin, index) => (
          <div
            key={index}
            className="cursor-pointer hover:scale-110 transition active:scale-95"
            onClick={() => handleSelectSkin(skin)}
          >
            {" "}
            <Image src={skin.src} alt={skin.name} width={90} height={90} />{" "}
          </div>
        ))}{" "}
      </div>{" "}
    </div>
  );
}
