"use client";
import { useEffect, useRef, useState, useCallback } from "react";
import Image from "next/image";

interface Skin {
  src: string;
  team: "blue" | "red";
  name: string;
}

export default function TradeWheel() {
  const canvasRef = useRef<HTMLCanvasElement>(null);
  const spinRef = useRef<HTMLDivElement>(null);

  const [blueTeam, setBlueTeam] = useState<Skin[]>([]);
  const [redTeam, setRedTeam] = useState<Skin[]>([]);
  const [showRedSkins, setShowRedSkins] = useState(false);

  const friction = 0.991;
  const animationRef = useRef<number>();
  const spinningRef = useRef(false);
  const angLocalRef = useRef(0);
  const angVelLocalRef = useRef(0);
  const alertShownRef = useRef(false);

  const blueSkins: Skin[] = [
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Blue 1", team: "blue" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Blue 2", team: "blue" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Blue 3", team: "blue" },
  ];
  const redSkins: Skin[] = [
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Red 1", team: "red" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Red 2", team: "red" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Red 3", team: "red" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Red 1", team: "red" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Red 2", team: "red" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Red 3", team: "red" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Red 1", team: "red" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Red 2", team: "red" },
    { src: "https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png", name: "Red 3", team: "red" },
  ];

  const allSkins = showRedSkins ? redSkins : blueSkins;

  const resetEverything = useCallback(() => {
    setBlueTeam([]);
    setRedTeam([]);
    angLocalRef.current = 0;
    angVelLocalRef.current = 0;
    const canvas = canvasRef.current;
    if (canvas) canvas.style.transform = `rotate(0rad)`;
  }, []);

  const drawWheel = useCallback(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext("2d");
    if (!ctx) return;

    const dia = canvas.width;
    const rad = dia / 2;
    ctx.clearRect(0, 0, dia, dia);

    const total = blueTeam.length + redTeam.length;

    if (total === 0) {
      ctx.beginPath();
      ctx.arc(rad, rad, rad, 0, 2 * Math.PI);
      ctx.fillStyle = "#364153";
      ctx.fill();
      return;
    }

    let startAngle = 0;
    const drawSector = (angle: number, color: string, label: string) => {
      ctx.beginPath();
      ctx.moveTo(rad, rad);
      ctx.arc(rad, rad, rad, startAngle, startAngle + angle);
      ctx.closePath();
      ctx.fillStyle = color;
      ctx.fill();

      ctx.save();
      ctx.translate(rad, rad);
      ctx.rotate(startAngle + angle / 2);
      ctx.textAlign = "right";
      ctx.fillStyle = "#fff";
      ctx.font = "bold 20px sans-serif";
      ctx.fillText(label, rad - 10, 10);
      ctx.restore();

      startAngle += angle;
    };

    blueTeam.forEach(() => {
      drawSector((1 / total) * 2 * Math.PI, "#1c398e", "");
    });
    redTeam.forEach(() => {
      drawSector((1 / total) * 2 * Math.PI, "#82181a", "");
    });
  }, [blueTeam, redTeam]);

  const getWinningTeam = useCallback(() => {
    const totalSectors = blueTeam.length + redTeam.length;
    if (totalSectors === 0) return null;

    const sectorAngle = (2 * Math.PI) / totalSectors;
    const currentAngle = angLocalRef.current;
    const pointerAngle = -Math.PI / 2;
    let angleFromStart = (pointerAngle - currentAngle) % (2 * Math.PI);
    if (angleFromStart < 0) angleFromStart += 2 * Math.PI;

    const winningSector = Math.floor(angleFromStart / sectorAngle);
    const sectorIndex = winningSector % totalSectors;

    if (sectorIndex < blueTeam.length) return "blue";
    else return "red";
  }, [blueTeam.length, redTeam.length]);

  const animate = useCallback(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;

    angVelLocalRef.current *= friction;
    if (angVelLocalRef.current < 0.002) {
      angVelLocalRef.current = 0;
      spinningRef.current = false;

      if (!alertShownRef.current) {
        const winner = getWinningTeam();
        if (winner) {
          setTimeout(() => {
            alert(`¡El equipo ganador es ${winner.toUpperCase()}!`);
            resetEverything();
          }, 2000);
        }
        alertShownRef.current = true;
      }

      if (animationRef.current) cancelAnimationFrame(animationRef.current);
      return;
    }

    angLocalRef.current += angVelLocalRef.current;
    angLocalRef.current %= 2 * Math.PI;
    canvas.style.transform = `rotate(${angLocalRef.current}rad)`;

    animationRef.current = requestAnimationFrame(animate);
  }, [friction, getWinningTeam, resetEverything]);

  useEffect(() => {
    drawWheel();
  }, [drawWheel]);

  useEffect(() => {
    const spinEl = spinRef.current;
    if (!spinEl) return;

    const handleSpinClick = () => {
      if (angVelLocalRef.current === 0 && blueTeam.length > 0 && redTeam.length > 0 && !spinningRef.current) {
        alertShownRef.current = false;
        angVelLocalRef.current = Math.random() * 0.5 + 0.25;
        spinningRef.current = true;
        animationRef.current = requestAnimationFrame(animate);
      } else if (blueTeam.length === 0 || redTeam.length === 0) {
        alert("Agrega al menos una skin a CADA lado para girar la ruleta");
      }
    };

    spinEl.addEventListener("click", handleSpinClick);
    return () => {
      spinEl.removeEventListener("click", handleSpinClick);
      if (animationRef.current) cancelAnimationFrame(animationRef.current);
    };
  }, [blueTeam.length, redTeam.length, animate]);

  const addSkin = (skin: Skin) => {
    if (skin.team === "blue") setBlueTeam((prev) => [...prev, skin]);
    if (skin.team === "red") setRedTeam((prev) => [...prev, skin]);
  };

  const removeSkin = (skin: Skin) => {
    if (skin.team === "blue") setBlueTeam((prev) => prev.filter((s) => s !== skin));
    if (skin.team === "red") setRedTeam((prev) => prev.filter((s) => s !== skin));
  };

  return (
    <div className="flex flex-col gap-4 p-2 mt-5 | md:mt-10 | lg:mt-10 |  xl:mt-10">
      {/* Ruleta arriba */}
      <div className="relative mx-auto w-[80%] md:w-full xl:w-full max-w-md">
        <div className="absolute top-1/4 md:top-1/3 left-1/2 transform -translate-x-1/2 -translate-y-1 z-10">
          <div className="w-2 h-0 border-l-8 border-r-8 border-b-12 border-l-transparent border-r-transparent border-grey"></div>
          <div className="w-4 h-8 bg-grey mx-auto"></div>
        </div>
        <canvas ref={canvasRef} width={500} height={500} className="w-full h-auto relative z-0"></canvas>
        <div
          ref={spinRef}
          className="absolute w-22 h-22 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 xl:w-24 xl:h-24 bg-grey text-white rounded-full flex items-center justify-center cursor-pointer z-20"
        >
          Mejorar
        </div>
      </div>

{/* Contenedores Azul y Rojo en fila */}
<div className="flex flex-row gap-4 w-full">
  {/* Contenedor Azul */}
  <div className="flex flex-col items-center gap-2 w-1/2 h-50 | md:h-70">
    <h3 className="text-blue-400 font-bold">Tu inventario</h3>
    <div className="bg-blue-900 p-2 rounded-md w-full h-full overflow-y-auto | md:w-60 md:max-w-60 md:max-h-50 md:h-50 | xl:w-80 xl:max-w-80 xl:max-h-60 xl:h-60">
      <div className="flex flex-wrap gap-2 justify-center">
        {blueTeam.map((skin, i) => (
          <div key={i} onClick={() => removeSkin(skin)}>
            <Image src={skin.src} alt={skin.name} width={50} height={50} />
          </div>
        ))}
      </div>
    </div>
    <p className="text-blue-300 text-sm mt-1">
      Probabilidad: {blueTeam.length > 0 ? Math.round((blueTeam.length / (blueTeam.length + redTeam.length)) * 100) : 0}%
    </p>
  </div>

  {/* Contenedor Rojo */}
  <div className="flex flex-col items-center gap-2 w-1/2 h-50 | md:h-70">
    <h3 className="text-red-400 font-bold">Disponible</h3>
    <div className="bg-red-900 p-2 rounded-md w-full h-full overflow-y-auto | md:w-60 md:max-w-60 md:max-h-50 md:h-50 | xl:w-80 xl:max-w-80 xl:max-h-60 xl:h-60">
      <div className="flex flex-wrap gap-2 justify-center">
        {redTeam.map((skin, i) => (
          <div key={i} onClick={() => removeSkin(skin)}>
            <Image src={skin.src} alt={skin.name} width={50} height={50} />
          </div>
        ))}
      </div>
    </div>
    <p className="text-red-300 text-sm mt-1">
      Probabilidad: {redTeam.length > 0 ? Math.round((redTeam.length / (blueTeam.length + redTeam.length)) * 100) : 0}%
    </p>
  </div>
</div>


      <div className="flex justify-center gap-4 mt-2">
        <button
          className="px-4 py-2 bg-gray-700 text-white rounded-md"
          onClick={() => setShowRedSkins(!showRedSkins)}
        >
          {showRedSkins ? "Mostrar tu inventario" : "Mostrar disponibles"}
        </button>
      </div>

      {/* Skins disponibles abajo */}
      <div className="self-center flex flex-wrap gap-4 justify-center mt-2 p-2 w-full| md:w-120 | lg:w-150">
        {allSkins.map((skin, i) => (
          <div
            key={i}
            className="cursor-pointer p-1 rounded-md"
            onClick={() => addSkin(skin)}
          >
            <Image src={skin.src} alt={skin.name} width={50} height={50} className="md:w-18"/>
            <p className="text-white text-xs text-center">{skin.team.toUpperCase()}</p>
          </div>
        ))}
      </div>
    </div>
  );
}