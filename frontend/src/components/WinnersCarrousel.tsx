"use client";

import Image from "next/image";
import Autoplay from "embla-carousel-autoplay";

import { Card, CardContent } from "@/components/ui/card";
import {
  Carousel,
  CarouselContent,
  CarouselItem,
  CarouselNext,
  CarouselPrevious,
} from "@/components/ui/carousel";

type Drop = {
  user: string;
  avatar: string;
  skin: string;
  skinImage: string;
  rarity: string;
  price: string;
};

const mockDrops: Drop[] = [
  {
    user: "Lauty",
    avatar: "/images/white-logo.png",
    skin: "AK-47 | Redline",
    skinImage: "/images/logos/white-logo.png",
    rarity: "red",
    price: "$89.50",
  },
  {
    user: "Mia",
    avatar: "/images/white-logo.png",
    skin: "AWP | Asiimov",
    skinImage: "/images/logos/black-logo.png",
    rarity: "pink",
    price: "$134.20",
  },
  {
    user: "Tom",
    avatar: "/images/white-logo.png",
    skin: "M4A4 | Howl",
    skinImage: "/images/logos/white-logo.png",
    rarity: "gold",
    price: "$980.00",
  },
    {
    user: "Lauty",
    avatar: "/images/white-logo.png",
    skin: "AK-47 | Redline",
    skinImage: "/images/logos/white-logo.png",
    rarity: "red",
    price: "$89.50",
  },
  {
    user: "Mia",
    avatar: "/images/white-logo.png",
    skin: "AWP | Asiimov",
    skinImage: "/images/logos/black-logo.png",
    rarity: "pink",
    price: "$134.20",
  },
  {
    user: "Tom",
    avatar: "/images/white-logo.png",
    skin: "M4A4 | Howl",
    skinImage: "/images/logos/white-logo.png",
    rarity: "gold",
    price: "$980.00",
  },
    {
    user: "Tom",
    avatar: "/images/white-logo.png",
    skin: "M4A4 | Howl",
    skinImage: "/images/logos/white-logo.png",
    rarity: "gold",
    price: "$980.00",
  },
    {
    user: "Lauty",
    avatar: "/images/white-logo.png",
    skin: "AK-47 | Redline",
    skinImage: "/images/logos/white-logo.png",
    rarity: "red",
    price: "$89.50",
  },
  {
    user: "Mia",
    avatar: "/images/white-logo.png",
    skin: "AWP | Asiimov",
    skinImage: "/images/logos/black-logo.png",
    rarity: "pink",
    price: "$134.20",
  },
  {
    user: "Tom",
    avatar: "/images/white-logo.png",
    skin: "M4A4 | Howl",
    skinImage: "/images/logos/white-logo.png",
    rarity: "gold",
    price: "$980.00",
  },
];

export default function WinnersCarousel() {
  return (
    <div className="w-full flex justify-center">
      <Carousel
        opts={{ align: "start", loop: true }}
        plugins={[
          Autoplay({
            delay: 2500,
            stopOnInteraction: false,
          }),
        ]}
        className="w-full">
        <CarouselContent>
          {mockDrops.map((drop, index) => (
            <CarouselItem key={index}
            className="basis-1/2 md:basis-1/4 lg:basis-1/5 xl:basis-1/9 flex justify-center">
              <div className="p-2">
                <Card className="bg-darker-grey border-neutral-800 rounded-xl w-44 h-32">
                  <CardContent className="flex items-center">
                    <div className="flex flex-row gap-5">
                      <Image
                      src={drop.avatar}
                      alt={drop.user}
                      width={50}
                      height={50}
                      className="rounded-full border border-neutral-700 hidden"
                    />

                    <div className="flex flex-col">
                      <span className="text-white font-semibold lg:text-xl">
                        {drop.user}
                      </span>
                      <span className="text-xs text-neutral-400 lg:text-md">{drop.skin}</span>

                      <span
                        className={`text-sm font-bold ${
                          drop.rarity === "gold"
                            ? "text-yellow-400"
                            : drop.rarity === "red"
                            ? "text-red-400"
                            : "text-pink-400"
                        }`}
                      >
                        {drop.price}
                      </span>
                    </div>
                    </div>
                    <div className="self-center">
                      <Image
                      src={drop.skinImage}
                      alt={drop.skin}
                      width={70}
                      height={70}
                      className=""
                    />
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