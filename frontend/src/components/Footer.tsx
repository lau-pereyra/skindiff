import Image from "next/image";
import {
  faInstagram,
  faXTwitter,
  faDiscord,
  faFacebook,
  faSteam,
  faYoutube,
} from "@fortawesome/free-brands-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/react-fontawesome";
export default function Footer() {
  return (
    <footer className="bg-darker-grey mt-10 p-5 pb-20 xl:pb-10">
      
      {/* Métodos de pago */}
      <div className="flex justify-center gap-4 py-4">
        
        <div className="flex items-center justify-center">
          
          <Image
            src="/images/logos/Mastercard.svg"
            alt="Mastercard"
            width={50}
            height={50}
            className="w-12 lg:w-18"
          />
        </div>
        <div className="flex items-center justify-center">
          
          <Image
            src="/images/logos/Trustly.svg"
            alt="Trustly"
            width={50}
            height={50}
            className="w-22 lg:w-30"
          />
        </div>
        <div className="flex items-center justify-center">
          
          <Image
            src="/images/logos/Visa.svg"
            alt="Visa"
            width={50}
            height={50}
            className="lg:w-22"
          />
        </div>
        <div className="flex items-center justify-center">
          
          <Image
            src="/images/logos/PayPal.svg"
            alt="Mastercard"
            width={50}
            height={50}
            className="w-22 lg:w-28"
          />
        </div>
      </div>
      <div>
        
        <div className="flex justify-around xl:justify-evenly">
          
          <Image
            src="/images/logos/white-logo.png"
            alt="Skin Diff"
            width={100}
            height={100}
            className="lg:w-35"
          />
          <div className="flex items-center gap-2">
            
            <a href="https://instagram.com" target="_blank" className="p-2">
              
              <FontAwesomeIcon
                icon={faInstagram}
                className="h-5 w-5 text-white lg:h-8 lg:w-8"
              />
            </a>
            <a href="https://twitter.com" target="_blank" className="p-2">
              
              <FontAwesomeIcon
                icon={faXTwitter}
                className="h-5 w-5 text-white lg:h-8 lg:w-8"
              />
            </a>
            <a href="https://facebook.com" target="_blank" className="p-2">
              
              <FontAwesomeIcon
                icon={faFacebook}
                className="h-5 w-5 text-white lg:h-8 lg:w-8"
              />
            </a>
            <a href="https://youtube.com" target="_blank" className="p-2">
              
              <FontAwesomeIcon
                icon={faYoutube}
                className="h-5 w-5 text-white lg:h-8 lg:w-8"
              />
            </a>
            <a href="https://discord.com" target="_blank" className="p-2">
              
              <FontAwesomeIcon
                icon={faDiscord}
                className="h-5 w-5 text-white lg:h-8 lg:w-8"
              />
            </a>
            <a
              href="https://steamcommunity.com"
              target="_blank"
              className="p-2"
            >
              
              <FontAwesomeIcon
                icon={faSteam}
                className="h-5 w-5 text-white lg:h-8 lg:w-8"
              />
            </a>
          </div>
        </div>
      </div>
      <div className="py-6 text-center lg:pb-10 xl:pb-0">
        
        <p className="uppercase text-white font-medium text-xs lg:text-lg">
          
          All Rights Reserved. Powered by Steam. Not affiliated with Valve Corp.
          <br /> Copyright © 2025 Skin Diff. All Rights Reserved.
        </p>
      </div>
    </footer>
  );
}
