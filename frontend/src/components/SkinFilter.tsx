"use client";
import { useState } from "react";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
interface SkinFilterProps {
  onFilter: (name: string, category: string) => void;
}
export default function SkinFilter({ onFilter }: SkinFilterProps) {
  const [search, setSearch] = useState("");
  const [category, setCategory] = useState("");
  const handleSearchChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const value = e.target.value;
    setSearch(value);
    onFilter(value, category);
  };
  const handleCategoryChange = (value: string) => {
    setCategory(value);
    onFilter(search, value);
  };
  return (
    <div className="flex flex-col sm:flex-row gap-2 w-4xl">
      {" "}
      <input
        type="text"
        placeholder="Buscar skin..."
        value={search}
        onChange={handleSearchChange}
        className="flex-1 px-3 py-2 rounded-md border border-neutral-700 bg-neutral-800 text-white"
      />{" "}
      <Select value={category} onValueChange={handleCategoryChange}>
        {" "}
        <SelectTrigger className="w-40 px- py-5 rounded-md border border-neutral-700 bg-neutral-800 text-neutral-400">
          {" "}
          <SelectValue placeholder="Categoría" />{" "}
        </SelectTrigger>{" "}
        <SelectContent className="bg-neutral-800 border-neutral-700 text-white">
          {" "}
          <SelectItem className="cursor-pointer" value="all">
            Todos
          </SelectItem>{" "}
          <SelectItem className="cursor-pointer" value="blue">
            Blue
          </SelectItem>{" "}
          <SelectItem className="cursor-pointer" value="purple">
            Purple
          </SelectItem>{" "}
          <SelectItem className="cursor-pointer" value="pink">
            Pink
          </SelectItem>{" "}
          <SelectItem className="cursor-pointer" value="red">
            Red
          </SelectItem>{" "}
        </SelectContent>{" "}
      </Select>{" "}
    </div>
  );
}
