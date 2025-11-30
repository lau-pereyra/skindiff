"use client";

interface CaseGradientProps {
  gradient: string;
  titleBottom: string;
  titleTopRight?: string;
  centerImage?: string;
  className?: string;
}

export default function CaseGradient({
  gradient,
  titleBottom,
  titleTopRight,
  centerImage,
  className,
}: CaseGradientProps) {
  return (
    <div
      className={`
        relative cursor-pointer 
        w-[30%] sm:w-[30%] md:w-[23%] xl:w-[15%]   /* ancho según tipo de caja y pantalla */
        max-w-[220px]     /* evita que se agranden demasiado en desktop */
        aspect-3/5 rounded-xl overflow-hidden m-2
        transform transition-transform duration-300 hover:scale-105
        ${className}
      `}
      style={{ background: gradient }}
    >
      {centerImage && (
        <img
          src={centerImage}
          alt={titleBottom}
          className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-1/2 h-auto object-contain"
        />
      )}

      {titleTopRight && (
        <div className="absolute top-2 right-2 bg-darker-grey p-2 rounded-md text-sm font-semibold text-white lg:text-xl xl:text-sm">
          {titleTopRight}
        </div>
      )}

      <div className="absolute bottom-2 left-1/2 -translate-x-1/2 text-center text-md font-bold text-white drop-shadow px-2 py-1 rounded-md whitespace-nowrap md:text-lg lg:text-2xl xl:text-xl">
        {titleBottom}
      </div>
    </div>
  );
}






// "use client";

// interface CaseGradientProps {
//   gradient: string;
//   titleBottom: string;
//   titleTopRight?: string;
//   centerImage?: string;
//   className?: string;
// }

// export default function CaseGradient({
//   gradient,
//   titleBottom,
//   titleTopRight,
//   centerImage,
//   className,
// }: CaseGradientProps) {
//   return (
//     <div
//       className={`relative cursor-pointer w-[40%] aspect-3/5 rounded-xl overflow-hidden m-2 
//                   md:w-[25%] xl:w-[15%] 
//                   transform transition-transform duration-300 hover:scale-105 ${className}`}
//       style={{ background: gradient }}
//     >
//       {centerImage && (
//         <img
//           src={centerImage}
//           alt={titleBottom}
//           className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-1/2 h-auto object-contain"
//         />
//       )}

//       {titleTopRight && (
//         <div className="absolute top-2 right-2 bg-darker-grey p-2 rounded-md text-sm font-semibold text-white lg:text-xl xl:text-sm">
//           {titleTopRight}
//         </div>
//       )}

//       <div className="absolute bottom-2 left-1/2 -translate-x-1/2 text-center text-md font-bold text-white drop-shadow px-2 py-1 rounded-md whitespace-nowrap md:text-lg lg:text-2xl xl:text-xl">
//         {titleBottom}
//       </div>
//     </div>
//     );
// }
