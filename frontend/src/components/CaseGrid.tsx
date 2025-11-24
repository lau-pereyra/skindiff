"use client";

import CaseCard from "./CaseCard";

export default function CasesGrid() {
  const cases = [
    { background: "/images/cases/messi_resized.jpg", titleBottom: "The G.O.A.T", titleTopRight: "10.0$" },
    { background: "/images/cases/messi_resized.jpg", titleBottom: "THE SECOND", titleTopRight: "7.00$" },
    { background: "/images/cases/messi_resized.jpg", titleBottom: "The G.O.A.T", titleTopRight: "10.0$" },
    { background: "/images/cases/messi_resized.jpg", titleBottom: "THE SECOND", titleTopRight: "7.00$" },
    { background: "/images/cases/messi_resized.jpg", titleBottom: "The G.O.A.T", titleTopRight: "10.0$" },
  ];

  return (
    <div className="xl:flex xl:flex-col ">
      <h1 className="text-white text-center text-xl font-medium my-5 md:text-2xl lg:text-3xl">Case of The Greatest of All Time</h1>
      <div className="flex flex-wrap justify-center gap-3 xl:w-[80%] xl:mx-auto">
      {cases.map((c, index) => (
        
          <CaseCard key={index}
            background={c.background}
            titleBottom={c.titleBottom}
            titleTopRight={c.titleTopRight}
          />
      ))}
    </div>
    </div>
  );
}
