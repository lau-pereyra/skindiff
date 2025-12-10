"use client";
import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import { useAuth } from "@/app/context/AuthContext";
import { toast } from "sonner";
import Image from "next/image";
import SkinFilter from "@/components/SkinFilter";

interface Skin {
  id: number;
  src: string;
  name: string;
  category: "blue" | "purple" | "pink" | "red";
}

export default function MakeCasePage() {
  const router = useRouter();
  const { user, accessToken } = useAuth();
  const [allSkins, setAllSkins] = useState<Skin[]>([]);
  const [filteredSkins, setFilteredSkins] = useState<Skin[]>([]);
  const [selectedSkins, setSelectedSkins] = useState<Skin[]>([]);
  const [caseName, setCaseName] = useState("");
  const [selectedBox, setSelectedBox] = useState<number | null>(null);
  const [errorMessage, setErrorMessage] = useState<string | null>(null);

  const MAX_SKINS = { red: 2, pink: 3, purple: 4, blue: 6 };
  const TOTAL_SKINS = 15;

  useEffect(() => {
    fetch("http://localhost:8000/api/skins/")
      .then((res) => res.json())
      .then((data) => {
        setAllSkins(data);
        setFilteredSkins(data);
      })
      .catch((err) => console.error(err));
  }, []);

  const handleSelectSkin = (skin: Skin) => {
    const countInCategory = selectedSkins.filter(
      (s) => s.category === skin.category
    ).length;
    if (countInCategory >= MAX_SKINS[skin.category]) return;
    if (selectedSkins.length >= TOTAL_SKINS) return;

    setSelectedSkins((prev) => [...prev, skin]);
  };

  const handleRemoveSkin = (indexToRemove: number) => {
    setSelectedSkins((prev) => prev.filter((_, i) => i !== indexToRemove));
  };

  const handleBoxSelect = (index: number) => {
    setSelectedBox(index);
  };

  const handleCreateCase = async () => {
    if (!user) {
      toast.warning("Debes iniciar sesión para crear una caja!");
      return;
    }

    if (!caseName.trim()) {
      toast.warning("Debes ingresar un nombre para la caja");
      return;
    }

    const counts = { red: 0, pink: 0, purple: 0, blue: 0 };
    selectedSkins.forEach((skin) => (counts[skin.category] += 1));

    if (
      counts.red !== 2 ||
      counts.pink !== 3 ||
      counts.purple !== 4 ||
      counts.blue !== 6
    ) {
      toast.warning("Debe seleccionar exactamente: 2 rojas, 3 rosas, 4 púrpuras y 6 azules");
      return;
    }

    try {
      const res = await fetch("http://localhost:8000/api/lootbox/create", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${accessToken}`,
        },
        body: JSON.stringify({
          name: caseName,
          skins: selectedSkins.map((skin) => ({ id: skin.id })),
        }),
      });

      const data = await res.json();

      if (!res.ok) {
        setErrorMessage(data.error || "Ocurrió un error al crear la caja");
        return;
      }

      setSelectedSkins([]);
      setCaseName("");
      setSelectedBox(null);
      setErrorMessage(null);

      router.push(`/openCase/${data.id}`);
    } catch (err) {
      console.error(err);
      setErrorMessage("Error al crear la caja");
    }
  };

  return (
    <div className="flex flex-col items-center xl:gap-6 xl:p-4 xl:justify-center xl:h-auto xl:mt-10">
      <div className="flex flex-col xl:gap-6 xl:w-7xl xl:flex-row">
        <div className="flex flex-col mx-auto w-80 md:w-120 xl:gap-4 xl:w-fit xl:h-fit">
          <input
            type="text"
            placeholder="Nombre de la caja"
            value={caseName}
            onChange={(e) => setCaseName(e.target.value)}
            className="px-4 py-2 m-5 xl:m-0 xl:px-3 xl:py-2 rounded-md border border-neutral-700 bg-neutral-800 text-white"
          />

          <div className="flex gap-3 | xl:my-15">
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
                  src="https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_fq2wP7qr6bqI5cvHDCzfBlbcv57JqF3zrxRkj4W6Dwo34dy6QPQAoC5ZyW6dU5cxvklfG/256fx256f"
                  alt={`Caja ${index + 1}`}
                  width={256}
                  height={256}
                  className="xl:w-full xl:h-45 object-cover"
                />
              </div>
            ))}
          </div>
        </div>

        {/* Panel de skins seleccionadas */}
        <div className="flex flex-col xl:gap-3 xl:flex-1">
          <div className="hidden overflow-y-auto bg-neutral-800 xl:p-4 rounded-md text-center text-white xl:flex flex-wrap xl:justify-center xl:items-center xl:gap-2 xl:h-100">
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

          {errorMessage && (
            <p className="text-red-500 text-center mb-2">{errorMessage}</p>
          )}

          <button
            className="bg-blue-600 text-white px-6 py-2 my-4 rounded-md font-semibold hover:bg-blue-700 transition w-fit self-center"
            onClick={handleCreateCase}
          >
            Crear Case
          </button>

          <div className="xl:hidden bg-neutral-800 rounded-md text-center text-white overflow-y-auto flex flex-wrap self-center justify-center items-center gap-2 p-3 w-90 h-40 md:p-1 md:w-130 md:h-60 lg:p-6 lg:w-140 lg:h-65">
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

      <div className="flex flex-wrap justify-center gap-3 w-100 h-fit md:w-[80%] lg:w-[70%] xl:w-[80%] xl:gap-5">
        {filteredSkins.map((skin, index) => (
          <div
            key={index}
            className="m-auto cursor-pointer hover:scale-110 transition"
            onClick={() => handleSelectSkin(skin)}
          >
            <Image
              src={skin.src}
              alt={skin.name}
              width={150}
              height={150}
              className="w-30 md:w-40 lg:w-55 xl:w-30 mx-auto"
            />
            <p className="text-neutral-400 text-center">{skin.name}</p>
          </div>
        ))}
      </div>
    </div>
  );
}
