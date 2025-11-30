"use client";

import CaseCard from "./CaseCard";

export default function FreeCase() {
  const freeCases = [
    {
      background:
        "linear-gradient(180deg, rgba(2,0,36,1) 0%, rgba(9,9,121,1) 35%, rgba(0,212,255,1) 100%)",
      titleBottom: "Caja Gratis 1",
    },
    {
      background: "linear-gradient(135deg, #ff0080 0%, #ff8c00 100%)",
      titleBottom: "Caja Gratis 2",
    },
    {
      background: "linear-gradient(180deg, #1e3c72 0%, #2a5298 100%)",
      titleBottom: "Caja Gratis 3",
    },
  ];

  const missionCases = [
    { background: "/images/cases/mission1.jpg", titleBottom: "Misión 1" },
    { background: "/images/cases/mission2.jpg", titleBottom: "Misión 2" },
    { background: "/images/cases/mission3.jpg", titleBottom: "Misión 3" },
    { background: "/images/cases/mission4.jpg", titleBottom: "Misión 4" },
    { background: "/images/cases/mission5.jpg", titleBottom: "Misión 5" },
    { background: "/images/cases/mission6.jpg", titleBottom: "Misión 6" },
    { background: "/images/cases/mission7.jpg", titleBottom: "Misión 7" },
    { background: "/images/cases/mission8.jpg", titleBottom: "Misión 8" },
    { background: "/images/cases/mission9.jpg", titleBottom: "Misión 9" },
    { background: "/images/cases/mission10.jpg", titleBottom: "Misión 10" },
  ];

  return (
    <div className="flex flex-col gap-10 xl:gap-14 py-6">

      {/* --------------------------- CAJAS GRATIS --------------------------- */}
      <section className="flex flex-col items-center gap-5">
        <h2 className="text-white text-2xl font-bold md:text-3xl lg:text-4xl">
          Cajas gratis
        </h2>

        <div className="flex flex-wrap justify-center gap-4 xl:w-[80%]">
          {freeCases.map((c, i) => (
            <CaseCard
              key={i}
              background={"linear-gradient(180deg, rgba(2,0,36,1) 0%, rgba(9,9,121,1) 35%, rgba(0,212,255,1) 100%)"}
              titleBottom={c.titleBottom}
            />
          ))}
        </div>
      </section>

      {/* ------------------------ CAJAS DE MISIÓN ------------------------ */}
      <section className="flex flex-col items-center gap-5">
        <h2 className="text-white text-2xl font-bold md:text-3xl lg:text-4xl">
          Cajas de misión
        </h2>

        <div className="flex flex-wrap justify-center gap-4 xl:w-[90%]">
          {missionCases.map((c, i) => (
            <CaseCard
              key={i}
              background={c.background}
              titleBottom={c.titleBottom}
            />
          ))}
        </div>
      </section>

    </div>
  );
}
