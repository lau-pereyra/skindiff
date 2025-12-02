"use client";

import { useEffect, useState, useRef } from "react";
import { useParams } from "next/navigation";
import Image from "next/image";

interface ApiSkin {
  id: number;
  name: string;
  weapon: string;
  quality: string;
  price: number;
  dropRate: number;
  image: string;
}

interface LootBoxResponse {
  id: number;
  name: string;
  price: number;
  creator: string;
  skins: ApiSkin[];
}

export default function CaseOpeningPage() {
  const { id } = useParams();
  const [lootbox, setLootbox] = useState<LootBoxResponse | null>(null);
  const [error, setError] = useState<string | null>(null);

  // saldo del usuario
  const [userBalance, setUserBalance] = useState<number>(0);

  // spin
  const scrollRef = useRef<HTMLDivElement | null>(null);
  const [isSpinning, setIsSpinning] = useState(false);
  const [items, setItems] = useState<ApiSkin[]>([]);
  const [winningSkin, setWinningSkin] = useState<ApiSkin | null>(null);

  // ================================
  //    🔥 FETCH USER BALANCE
  // ================================
  useEffect(() => {
    const fetchUser = async () => {
      const res = await fetch("http://localhost:8000/api/user/1");
      const data = await res.json();
      setUserBalance(data.balance);
    };

    fetchUser();
  }, []);

  // ================================
  //    🔥 FETCH A LA CAJA
  // ================================
  useEffect(() => {
    if (!id) return;

    const fetchLootbox = async () => {
      try {
        const res = await fetch(`http://localhost:8000/api/lootbox/${id}`);
        if (!res.ok) throw new Error("No se encontró la caja");

        const data: LootBoxResponse & { skins: ApiSkin[] } = await res.json();
        setLootbox(data);

        const pickSkinByDropRate = (skins: ApiSkin[]): ApiSkin => {
          const rand = Math.random();
          let cumulative = 0;
          for (const skin of skins) {
            cumulative += skin.dropRate;
            if (rand <= cumulative) return skin;
          }
          return skins[skins.length - 1];
        };

        const winner = pickSkinByDropRate(data.skins);

        const clones = Array(100)
          .fill(null)
          .map((_, i) => data.skins[i % data.skins.length]);

        const shuffled = [...clones];
        for (let i = shuffled.length - 1; i > 0; i--) {
          const j = Math.floor(Math.random() * i);
          [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
        }

        shuffled[20] = winner;

        setItems(shuffled);
        setWinningSkin(winner);
      } catch (err: any) {
        setError(err.message);
      }
    };

    fetchLootbox();
  }, [id]);

  // ================================
  //     🎰 SPIN + SALDO
  // ================================
  const spin = async () => {
    if (isSpinning || !winningSkin || !lootbox) return;

    // 1️⃣ verificar saldo
    if (userBalance < lootbox.price) {
      alert("No tienes suficiente saldo para abrir esta caja.");
      return;
    }

    // 2️⃣ descontar del backend
    try {
      const res = await fetch("http://localhost:8000/api/user/remove-balance", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          userId: 1,
          amount: lootbox.price,
        }),
      });

      const data = await res.json();
      if (!res.ok) throw new Error();

      // actualizar saldo en frontend
      setUserBalance(data.newBalance);
    } catch (err) {
      alert("Error descontando saldo.");
      return;
    }

    // 3️⃣ continuar con el spin
    setIsSpinning(true);

    const container = scrollRef.current;
    if (!container) return;

    const cardWidth = 180;

    function getTargetIndex(): number {
      const width = window.innerWidth;
      let min: number, max: number;

      if (width <= 430) {
        min = 11.3; max = 11.7;
      } else if (width <= 768) {
        min = 16.9; max = 17.5;
      } else if (width <= 1024) {
        min = 19.1; max = 19.9;
      } else {
        min = 21.4; max = 22.2;
      }

      return min + Math.random() * (max - min);
    }

    const targetIndex = getTargetIndex();
    const targetScroll =
      targetIndex * cardWidth - container.clientWidth / 2 + cardWidth / 2;

    let pos = 0;
    let velocity = 55 + Math.random() * 25;

    const saveWinningSkin = async (skinId: number) => {
      try {
        const res = await fetch("http://localhost:8000/api/user/add-skin", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ skinVariantId: skinId, userId: 1 }),
        });
        const data = await res.json();
        console.log("Skin guardada:", data);
      } catch (err) {
        console.error("Error guardando skin:", err);
      }
    };

    const animate = () => {
      const distance = targetScroll - pos;
      const totalDistance = targetScroll;
      const progress = Math.min(pos / totalDistance, 1);

      const ease = Math.pow(progress, 2);
      const baseSpeed = 45;

      velocity = baseSpeed * (1 - ease) + 1;

      pos += velocity;
      if (pos >= targetScroll) pos = targetScroll;

      container.scrollLeft = pos;

      if (Math.abs(distance) < 1) {
        container.scrollLeft = targetScroll;
        setIsSpinning(false);

        if (winningSkin) saveWinningSkin(winningSkin.id);

        setTimeout(() => alert(`Ganaste: ${winningSkin.name}!`), 200);
        return;
      }

      requestAnimationFrame(animate);
    };

    requestAnimationFrame(animate);
  };

  if (error) return <p className="text-red-500">{error}</p>;
  if (!lootbox) return <p className="text-white p-10">Cargando caja...</p>;

  const qualityOrder: Record<string, number> = {
    Blue: 1,
    Purple: 2,
    Pink: 3,
    Red: 4,
  };

  const rarityGradient: Record<string, string> = {
    Blue: "linear-gradient(135deg, #1a1a2e 0%, #162447 50%, #1f4068 100%)",
    Purple: "linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)",
    Pink: "linear-gradient(135deg, #6f1b91 0%, #9c4ca8 50%, #b374c4 100%)",
    Red: "linear-gradient(135deg, #900000 0%, #b22222 50%, #a00000 100%)",
  };

  return (
    <div className="flex flex-col items-center mt-10">
      <h1 className="text-white p-5 font-light text-xl md:text-2xl lg:text-3xl xl:text-3xl">
        {lootbox.name}
      </h1>

      {/* 💰 saldo */}
      <p className="text-yellow-400 text-lg mb-4">
        Saldo: ${userBalance.toFixed(2)}
      </p>

      {/* Flecha */}
      <div className="relative xl:w-full xl:max-w-4xl">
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
          className="w-full overflow-hidden whitespace-nowrap py-4 rounded-lg
          max-w-sm sm:max-w-md md:max-w-lg lg:max-w-2xl xl:max-w-4xl"
        >
          <div className="flex gap-4">
            {items.map((skin, i) => (
              <div
                key={i}
                className="rounded-lg flex flex-col items-center justify-center shrink-0
                w-[90px] h-[90px]
                sm:w-[110px] sm:h-[110px]
                md:w-[140px] md:h-[140px]
                lg:w-40 lg:h-40
                xl:w-[180px] xl:h-[180px]"
                style={{ background: rarityGradient[skin.quality] ?? "#333" }}
              >
                <Image
                  src={skin.image}
                  alt={skin.name}
                  width={150}
                  height={150}
                  className="w-20 md:w-[110px] lg:w-[130px] xl:w-[150px] object-contain"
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
        className="bg-yellow-400 text-darker-grey rounded-lg mt-6 hover:bg-yellow-500 px-5 py-2 md:text-lg md:px-6 md:py-3 lg:text-xl lg:px-7 lg:py-4 xl:text-xl xl:px-6 xl:py-3"
      >
        {isSpinning ? "Abriendo..." : `Abrir ($${lootbox.price})`}
      </button>

      {/* Lista de skins */}
      <div className="flex flex-wrap justify-center gap-3 w-full h-fit md:w-[80%] lg:w-[80%] xl:w-[80%] mt-10">
        {[...lootbox.skins]
          .sort((a, b) => qualityOrder[a.quality] - qualityOrder[b.quality])
          .map((skin) => (
            <div
              key={skin.id}
              className="relative cursor-pointer hover:scale-110 transition active:scale-95 rounded-lg p-2 card-corner-border"
              style={{ background: rarityGradient[skin.quality] ?? "#333" }}
            >
              <div className="flex flex-col items-center">
                <Image
                  src={skin.image}
                  alt={skin.name}
                  width={150}
                  height={150}
                  className="w-17 md:w-28 lg:w-32 xl:w-36 object-contain"
                />

                <p className="text-center text-sm mt-2 text-white">
                  {skin.name}
                </p>
                <p className="text-center text-xs text-gray-300">
                  {skin.quality}
                </p>
              </div>
            </div>
          ))}
      </div>
    </div>
  );
}
