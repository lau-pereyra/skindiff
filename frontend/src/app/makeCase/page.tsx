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
    { src: "/images/logos/white-logo.png", name: "Skin 1", category: "blue" },
    { src: "/images/logos/white-logo.png", name: "Skin 2", category: "purple",},
    { src: "/images/logos/white-logo.png", name: "Skin 3", category: "pink" },
    { src: "/images/logos/white-logo.png", name: "Skin 4", category: "red" },
    { src: "/images/logos/white-logo.png", name: "Skin 5", category: "blue" },
    { src: "/images/logos/white-logo.png", name: "Skin 6", category: "purple" },
    { src: "/images/logos/white-logo.png", name: "Skin 7", category: "pink" },
    { src: "/images/logos/white-logo.png", name: "Skin 8", category: "red" },
    { src: "/images/logos/white-logo.png", name: "Skin 9", category: "red" },
    { src: "/images/logos/white-logo.png", name: "Skin 10", category: "red" },
  { src: "/images/logos/white-logo.png", name: "Skin 4", category: "red" },
    { src: "/images/logos/white-logo.png", name: "Skin 5", category: "blue" },
    { src: "/images/logos/white-logo.png", name: "Skin 6", category: "purple" },
    { src: "/images/logos/white-logo.png", name: "Skin 7", category: "pink" },
    { src: "/images/logos/white-logo.png", name: "Skin 8", category: "red" },
    { src: "/images/logos/white-logo.png", name: "Skin 9", category: "red" },
    { src: "/images/logos/white-logo.png", name: "Skin 10", category: "red" },];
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
    <div className="flex flex-col items-center xl:items-center xl:gap-6 xl:p-4 xl:justify-center xl:h-auto xl:mt-10">
      
      <div className="flex flex-col xl:gap-6 xl:w-7xl xl:flex-row">
        
        <div className="flex flex-col mx-auto w-80 md:w-120 xl:gap-4 xl:w-110">
          
          <input type="text" placeholder="Nombre de la caja" value={caseName}
            onChange={(e) => setCaseName(e.target.value)}
            className="px-4 py-2 m-5 xl:m-0 xl:px-3 xl:py-2 rounded-md border border-neutral-700 bg-neutral-800 text-white"/>
          <div className="flex gap-3">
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
                <Image
                  src="/images/cases/messi_resized.jpg"
                  alt={`Caja ${index + 1}`}
                  width={1280}
                  height={720}
                  className="xl:w-full xl:h-85 object-cover"
                />
              </div>
            ))}
          </div>
        </div>
        <div className="flex flex-col xl:gap-3 xl:flex-1">
          
          <div className="hidden bg-neutral-800 xl:p-4 rounded-md text-center text-white xl:flex flex-wrap xl:justify-center xl:items-center xl:gap-2 xl:h-100">
            
            {selectedSkins.length === 0 && (
              <p className="text-neutral-400 text-sm">
                
                No hay skins seleccionadas
              </p>
            )}
            {selectedSkins.map((skin, index) => (
              <div
                key={index}
                className="cursor-pointer"
                onClick={() => handleRemoveSkin(index)}
              >
                <Image
                  src={skin.src}
                  alt={skin.name}
                  width={150}
                  height={150}
                  className="rounded-md border border-neutral-700 flex-none"
                />
              </div>
            ))}
          </div>
          <button className="bg-blue-600 text-white px-6 py-2 my-4 rounded-md font-semibold hover:cursor-pointer hover:bg-blue-700 transition w-fit self-center">
            Crear Case
          </button>
          <div className="xl:hidden bg-neutral-800 rounded-md text-center text-white flex flex-wrap self-center justify-center items-center gap-2 p-2 w-90 h-40 md:p-4 md:w-130 md:h-60 lg:p-6 lg:w-140 lg:h-65">
            
            {selectedSkins.length === 0 && (
              <p className="text-neutral-400 text-sm md:text-lg">
                
                No hay skins seleccionadas
              </p>
            )}
            {selectedSkins.map((skin, index) => (
              <div
                key={index}
                className="cursor-pointer"
                onClick={() => handleRemoveSkin(index)}
              >
                
                <Image
                  src={skin.src}
                  alt={skin.name}
                  width={150}
                  height={150}
                  className="w-15 md:w-20 lg:w-22 rounded-md border border-neutral-700"
                />
              </div>
            ))}
          </div>
        </div>
      </div>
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
      />

      <div className="flex flex-wrap justify-center gap-3 w-100 h-fit md:w-[80%] lg:w-[70%] xl:w-[80%]">        
        {filteredSkins.map((skin, index) => (
          <div
            key={index}
            className="cursor-pointer hover:scale-110 transition active:scale-95"
            onClick={() => handleSelectSkin(skin)}
          >
            
            <Image 
              src={skin.src} 
              alt={skin.name} 
              width={150} 
              height={150} 
              className="w-15 md:w-22 lg:w-25 xl:w-30"/>
          </div>
        ))}
      </div>
    </div>
  );
}
