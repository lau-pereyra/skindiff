"use client";

import { useRef, useState, useEffect } from "react";
import Image from "next/image";

export interface Skin {
  id: number;
  name: string;
  src: string;
  rarity: string;
}

interface CaseOpeningProps {
  skins: Skin[];
}

export default function CaseOpening({ skins }: CaseOpeningProps) {
  const scrollRef = useRef<HTMLDivElement | null>(null);
  const [isSpinning, setIsSpinning] = useState(false);
  const [items, setItems] = useState<Skin[]>([]);
  const [winningSkin, setWinningSkin] = useState<Skin | null>(null);

  useEffect(() => {
    if (!skins || skins.length === 0) return;

    const winner = skins[Math.floor(Math.random() * skins.length)];
    setWinningSkin(winner);

    const clones = Array(100).fill(null).map((_, i) => skins[i % skins.length]);
    const shuffled = [...clones];

    for (let i = shuffled.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * i);
      [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }

    shuffled[20] = winner;
    setItems(shuffled);
  }, [skins]);

  const spin = () => {
    if (isSpinning || !winningSkin) return;
    setIsSpinning(true);

    const container = scrollRef.current;
    if (!container) return;

    const cardWidth = 180;

    const getTargetIndex = (): number => {
      const width = window.innerWidth;
      let min: number, max: number;

      if (width <= 430) min = 11.3, max = 11.7;
      else if (width <= 768) min = 16.9, max = 17.5;
      else if (width <= 1024) min = 19.1, max = 19.9;
      else min = 21.4, max = 22.2;

      return min + Math.random() * (max - min);
    };

    const targetIndex = getTargetIndex();
    const targetScroll = targetIndex * cardWidth - container.clientWidth / 2 + cardWidth / 2;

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
        setTimeout(() => alert(`¡Ganaste: ${winningSkin?.name}!`), 200);
        return;
      }
      requestAnimationFrame(animate);
    };

    requestAnimationFrame(animate);
  };

  return (
    <div className="flex flex-col items-center mt-10">
      <h1 className="text-white p-5 font-light text-xl md:text-2xl lg:text-3xl xl:text-3xl">
        The G.O.A.T
      </h1>

      <div className="relative xl:w-full xl:max-w-4xl">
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
          className="w-full overflow-hidden whitespace-nowrap py-4 bg-darker-grey rounded-lg"
        >
          <div className="flex gap-4">
            {items.map((skin, i) => (
              <div
                key={i}
                className="bg-grey rounded-lg flex flex-col items-center justify-center shrink-0
                           w-[90px] h-[90px] sm:w-[110px] sm:h-[110px] md:w-[140px] md:h-[140px]
                           lg:w-40 lg:h-40 xl:w-[180px] xl:h-[180px]"
              >
                <p>{skin.name}</p>
                <Image src={skin.src} alt={skin.name} width={140} height={140} />
              </div>
            ))}
          </div>
        </div>
      </div>

      <button
        onClick={spin}
        disabled={isSpinning}
        className="bg-yellow-400 text-darker-grey rounded-lg mt-6 hover:bg-yellow-500 px-5 py-2 md:text-lg md:px-6 md:py-3 lg:text-xl lg:px-7 lg:py-4"
      >
        {isSpinning ? "Abriendo..." : "Abrir"}
      </button>
    </div>
  );
}
