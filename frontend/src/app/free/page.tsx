"use client";

import CaseGradient from "@/components/CaseGradient";

export default function FreeCases() {
  const freeCases = [
    { gradient: "linear-gradient(135deg, #1a1a2e 0%, #162447 50%, #1f4068 100%)", titleBottom: "⭐" },
    { gradient: "linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)", titleBottom: "⭐⭐" },
    { gradient: "linear-gradient(135deg, #900000 0%, #b22222 50%, #a00000 100%)", titleBottom: "⭐⭐⭐" },
  ];

  const missionCases = [
    { gradient: "linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%)", titleBottom: "Nivel 1" },
    { gradient: "linear-gradient(135deg, #1f1c2c 0%, #928dab 50%, #1f4068 100%)", titleBottom: "Nivel 2" },
    { gradient: "linear-gradient(135deg, #162447 0%, #1f4068 50%, #1a1a2e 100%)", titleBottom: "Nivel 3" },
    { gradient: "linear-gradient(135deg, #3a1c71 0%, #d76d77 50%, #ffaf7b 100%)", titleBottom: "Nivel 4" },
    { gradient: "linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)", titleBottom: "Nivel 5" },
    { gradient: "linear-gradient(135deg, #8e0e00 0%, #1f1c18 50%, #c20000 100%)", titleBottom: "Nivel 6" },
    { gradient: "linear-gradient(135deg, #667eea 0%, #764ba2 50%, #2a2a72 100%)", titleBottom: "Nivel 7" },
    { gradient: "linear-gradient(135deg, #ff6a00 0%, #ee0979 50%, #ff3c00 100%)", titleBottom: "Nivel 8" },
    { gradient: "linear-gradient(135deg, #3a1c71 0%, #d76d77 50%, #ffaf7b 100%)", titleBottom: "Nivel 9" },
    { gradient: "linear-gradient(135deg, #ff4e50 0%, #f9d423 50%, #ff7e5f 100%)", titleBottom: "Nivel 10" },
  ];

  return (
    <div className="flex flex-col gap-10 xl:gap-14 py-6">
      {/* Cajas diarias */}
      <section className="flex flex-col items-center gap-5">
        <h2 className="text-white uppercase text-2xl font-bold md:text-3xl lg:text-4xl">Cajas diarias</h2>
        <div className="flex flex-wrap justify-center gap-4 w-full">
          {freeCases.map((c, i) => (
            <CaseGradient
              key={i}
              gradient={c.gradient}
              titleBottom={c.titleBottom}
              centerImage="/images/logos/white-logo.png"
            />
          ))}
        </div>
      </section>

      {/* Cajas por tareas */}
      <section className="flex flex-col items-center gap-5">
        <h2 className="text-white uppercase text-2xl font-bold md:text-3xl lg:text-4xl">Cajas por tareas</h2>
        <div className="flex flex-wrap justify-center gap-4 w-full lg:w-[95%] xl:w-[75%]">
          {missionCases.map((c, i) => (
            <CaseGradient
              key={i}
              gradient={c.gradient}
              titleBottom={c.titleBottom}
              centerImage="/images/logos/white-logo.png"
            />
          ))}
        </div>
      </section>
    </div>
  );
}
