"use client";

import Image from "next/image";

interface ImageCardProps {
  background: string;
  titleBottom: string;
  titleTopRight?: string;
  className?: string;
}

export default function CaseCard({
  background,
  titleBottom,
  titleTopRight,
  className,
}: ImageCardProps) {
  return (
    <div
      className={`relative w-[40%] rounded-xl overflow-hidden mx-auto 
                  transition-transform duration-300 hover:scale-105
                  ${className} md:w-[25%] xl:w-65`}
    >
      <Image
        src={background}
        alt={titleBottom}
        width={1280}
        height={720}
        className="object-contain"
      />

      {titleTopRight && (
        <div className="absolute bg-darker-grey p-2 rounded-md top-2 right-2 text-sm font-semibold text-white lg:text-xl xl:text-sm">
          {titleTopRight}
        </div>
      )}

      <div className="absolute bg-darker-grey p-2 rounded-md bottom-2 left-1/2 -translate-x-1/2 text-center text-md font-bold text-white drop-shadow whitespace-nowrap md:text-lg lg:text-2xl xl:text-xl">
        {titleBottom}
      </div>
    </div>
  );
}
