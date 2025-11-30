"use client";

import { useRef, useState, useEffect } from "react";
import Image from "next/image";

interface Skin {
  id: number;
  name: string;
  src: string;
  rarity: string;
}

export default function CaseOpening() {
  const skins: Skin[] = [
    { id: 1, name: "AK Blue", src: "/images/logos/white-logo.png", rarity: "blue" },
    { id: 2, name: "M4 Red", src: "/images/logos/white-logo.png", rarity: "red" },
    { id: 3, name: "AWP Pink", src: "/images/logos/white-logo.png", rarity: "pink" },
    { id: 4, name: "Deagle", src: "/images/logos/white-logo.png", rarity: "purple" },
    { id: 5, name: "Karambit", src: "/images/logos/white-logo.png", rarity: "gold" },
    { id: 6, name: "Glock Green", src: "/images/logos/white-logo.png", rarity: "green" },
    { id: 7, name: "USP-S Blue", src: "/images/logos/white-logo.png", rarity: "blue" },
    { id: 8, name: "FAMAS Orange", src: "/images/logos/white-logo.png", rarity: "orange" },
    { id: 9, name: "P90 Yellow", src: "/images/logos/white-logo.png", rarity: "yellow" },
    { id: 10, name: "AWP Dragon", src: "/images/logos/white-logo.png", rarity: "gold" },
    { id: 11, name: "M4A1-S Nitro", src: "/images/logos/white-logo.png", rarity: "purple" },
    { id: 12, name: "AK Fire", src: "/images/logos/white-logo.png", rarity: "red" },
    { id: 13, name: "Deagle Blaze", src: "/images/logos/white-logo.png", rarity: "gold" },
    { id: 14, name: "SSG 08 Blood", src: "/images/logos/white-logo.png", rarity: "pink" },
    { id: 15, name: "P250 Modern", src: "/images/logos/white-logo.png", rarity: "blue" },
    { id: 16, name: "MP9 Ruby", src: "/images/logos/white-logo.png", rarity: "red" },
    { id: 17, name: "UMP Carbon", src: "/images/logos/white-logo.png", rarity: "black" },
    { id: 18, name: "Galil AR Sand", src: "/images/logos/white-logo.png", rarity: "yellow" },
    { id: 19, name: "Nova Green", src: "/images/logos/white-logo.png", rarity: "green" },
    { id: 20, name: "AUG Midnight", src: "/images/logos/white-logo.png", rarity: "purple" },
    { id: 21, name: "CZ75 Gold", src: "/images/logos/white-logo.png", rarity: "gold" },
    { id: 22, name: "MAC-10 Neon", src: "/images/logos/white-logo.png", rarity: "pink" },
    { id: 23, name: "Scout Sky", src: "/images/logos/white-logo.png", rarity: "blue" },
    { id: 24, name: "FAMAS Hex", src: "/images/logos/white-logo.png", rarity: "orange" },
    { id: 25, name: "AK Redline", src: "/images/logos/white-logo.png", rarity: "red" },
  ];

  const scrollRef = useRef<HTMLDivElement | null>(null);
  const [isSpinning, setIsSpinning] = useState(false);
  const [items, setItems] = useState<Skin[]>([]);
  const [winningSkin, setWinningSkin] = useState<Skin | null>(null);

  useEffect(() => {
    const winner = skins[Math.floor(Math.random() * skins.length)];
    setWinningSkin(winner);
    console.log(winner)

    const clones = Array(100).fill(null).map((_, i) => skins[i % skins.length]);

    const shuffled = [...clones];
    for (let i = shuffled.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * i);
      [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }

    shuffled[20] = winner;
    setItems(shuffled);
  }, []);

  const spin = () => {
    if (isSpinning || !winningSkin) return;
    setIsSpinning(true);

    const container = scrollRef.current;
    if (!container) return;

    const cardWidth = 180;

  // const targetIndex = 11.5; //Para iphone = 11.3 || 11.7

  // const targetIndex = 16.9; //Para ipad mini = 16.9 || 17.5

  // const targetIndex = 19.9; //Para ipad pro = 19.1 || 19.9
  
  // const targetIndex = 22; //Para desktop = 21.4 || 22.2

function getTargetIndex(): number {
    const width = window.innerWidth;
    let min: number, max: number;

    if (width <= 430) { // iPhone 14 Pro Max
      min = 11.3; max = 11.7;
    } else if (width <= 768) { // iPad Mini
      min = 16.9; max = 17.5;
    } else if (width <= 1024) { // iPad Pro
      min = 19.1; max = 19.9;
    } else { // Desktop
      min = 21.4; max = 22.2;
    }

    return min + Math.random() * (max - min);
  }

  const targetIndex = getTargetIndex();

    const targetScroll =
      targetIndex * cardWidth - container.clientWidth / 2 + cardWidth / 2;

    let pos = 0;
    let velocity = 55 + Math.random() * 25;

    const animate = () => {
  const distance = targetScroll - pos;

  const totalDistance = targetScroll;
  const progress = Math.min(pos / totalDistance, 1);

  const ease = 1 - Math.pow(1 - progress, 3);

  const baseSpeed = 45;

  velocity = baseSpeed * (1 - ease) + 1;

  pos += velocity;
  if (pos >= targetScroll) pos = targetScroll;

  container.scrollLeft = pos;

  if (Math.abs(distance) < 1) {
    container.scrollLeft = targetScroll;
    setIsSpinning(false);
    setTimeout(() => alert(`¡Ganaste: ${winningSkin.name}!`), 200);
    return;
  }

  requestAnimationFrame(animate);
};


    requestAnimationFrame(animate);
  };

  return (
    <div className="flex flex-col items-center mt-10">
      <h1 className="text-white p-5 font-light text-xl | md:text-2xl  | lg:text-3xl | xl:text-3xl ">The G.O.A.T</h1>

      <div className="relative | xl:w-full xl:max-w-4xl">

        {/* Flecha amarilla */}
        <div
          className="absolute bottom-0 left-1/2 -translate-x-1/2 z-20 
          w-0 h-0 
          border-l-20 border-l-transparent
          border-r-20 border-r-transparent
          border-b-20 border-b-yellow-400"
        />

        {/* Carousel */}
        <div
  ref={scrollRef}
  className="
    w-full overflow-hidden whitespace-nowrap py-4 bg-darker-grey rounded-lg
    max-w-sm
    sm:max-w-md
    md:max-w-lg
    lg:max-w-2xl
    xl:max-w-4xl
  "
>
  <div className="flex gap-4">
    {items.map((skin, i) => (
      <div
        key={i}
        className="
          bg-grey rounded-lg flex flex-col items-center justify-center shrink-0
          
          w-[90px] h-[90px]          /* Mobile - iPhone */
          sm:w-[110px] sm:h-[110px]  /* Mobile grande */
          md:w-[140px] md:h-[140px]  /* iPad Mini */
          lg:w-40 lg:h-40  /* iPad Pro */
          xl:w-[180px] xl:h-[180px]  /* Desktop */
        "
      >
        <p className="text-xs sm:text-sm md:text-base">{skin.name}</p>

        <Image
          src={skin.src}
          alt={skin.name}
          width={140}
          height={140}
          className="
            w-20 h-20
            md:w-[110px] md:h-[110px]
            lg:w-[130px] lg:h-[130px]
            xl:w-[150px] xl:h-[150px]
          "
        />
      </div>
    ))}
  </div>
</div>

      </div>

      {/* Botón */}
      <button
        onClick={spin}
        disabled={isSpinning}
        className="bg-yellow-400 text-darker-grey rounded-lg mt-6 hover:bg-yellow-500 | px-5 py-2 | md:text-lg md:px-6 md:py-3 | lg:text-xl lg:px-7 lg:py-4 |xl:text-xl xl:px-6 xl:py-3"
      >
        {isSpinning ? "Abriendo..." : "Abrir"}
      </button>

      {/* Grid de skins */}
      <div className="flex flex-wrap justify-center gap-3 w-full h-fit md:w-[80%] lg:w-[80%] xl:w-[80%] mt-10">
        {skins.map((skin) => (
          <div
            key={skin.id}
            className="cursor-pointer hover:scale-110 transition active:scale-95 bg-grey rounded-lg p-2"
            onClick={() => console.log("Seleccionaste:", skin.name)}
          >
            <Image
              src={skin.src}
              alt={skin.name}
              width={150}
              height={150}
              className="w-17 md:w-28 lg:w-32 xl:w-36"
            />
          </div>
        ))}
      </div>
    </div>
  );
}
