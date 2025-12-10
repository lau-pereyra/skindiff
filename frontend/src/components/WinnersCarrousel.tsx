"use client";

import Image from "next/image";
import Autoplay from "embla-carousel-autoplay";
import { useEffect, useState } from "react";
import { Card, CardContent } from "@/components/ui/card";
import {
  Carousel,
  CarouselContent,
  CarouselItem,
} from "@/components/ui/carousel";

type Drop = {
  user: string;
  skin: string;
  skinImage: string;
  rarity: string;
  price: string;
};

export default function WinnersCarousel() {
  const [drops, setDrops] = useState<Drop[]>([]);

  useEffect(() => {
    async function fetchDrops() {
      try {
        const res = await fetch(
          "http://localhost:8000/api/skin-variants/owned"
        );
        if (!res.ok) throw new Error("Failed to fetch drops");
        const data: Drop[] = await res.json();
        setDrops(data);
      } catch (error) {
        console.error(error);
      }
    }

    fetchDrops();
  }, []);

  return (
    <div className="w-full flex justify-center">
      <Carousel
        opts={{ align: "start", loop: true }}
        plugins={[Autoplay({ delay: 2500, stopOnInteraction: false })]}
        className="w-full"
      >
        <CarouselContent>
          {drops.map((drop, index) => (
            <CarouselItem
              key={index}
              className="basis-1/2 md:basis-1/3 lg:basis-1/4 xl:basis-1/8 flex justify-center"
            >
              <div className="p-2">
                <Card className="bg-darker-grey border-neutral-800 rounded-xl w-48 h-35">
                  <CardContent className="flex items-center">
                    <div className="flex flex-col gap-1">
                      <span className="text-white font-semibold lg:text-xl">
                        {drop.user}
                      </span>
                      <span className="text-xs text-neutral-400 lg:text-md">
                        {drop.skin}
                      </span>
                    </div>
                    <div className="ml-auto self-center text-center">
                      <Image
                        src={drop.skinImage}
                        alt={drop.skin}
                        width={100}
                        height={100}
                        className="w-30"
                      />
                      <span
                        className={`text-sm font-bold ${
                          drop.rarity === "red"
                            ? "text-red-400"
                            : drop.rarity === "pink"
                            ? "text-pink-400"
                            : drop.rarity === "purple"
                            ? "text-purple-400"
                            : "text-blue-400"
                        }`}
                      >
                        {drop.price}
                      </span>
                    </div>
                  </CardContent>
                </Card>
              </div>
            </CarouselItem>
          ))}
        </CarouselContent>
      </Carousel>
    </div>
  );
}
