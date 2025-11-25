import Image from "next/image";

export default function Footer() {
  return (
    <footer className="bg-navy-800 text-navy-200 mt-10">
      {/* Barra de estadísticas */}
      <div className="border-t border-navy-600 bg-navy-700">
        <div className="container mx-auto flex justify-evenly gap-4 py-6 lg:py-9 lg:justify-center">
          {/* Stat 1 */}
          <div className="flex items-center gap-3">
            <div>
              <span className="block text-gold-400 font-semibold text-xl">
                8 622
              </span>
              <span className="block text-xs uppercase">Conectado</span>
            </div>
          </div>

          {/* Stat 2 */}
          <div className="flex items-center gap-3">
            <svg className="h-8 w-8 text-gold-400">
              <use xlinkHref="/images/Paypal.svg"></use>
            </svg>
            <div>
              <span className="block text-gold-400 font-semibold text-xl">
                13 681 227
              </span>
              <span className="block text-xs uppercase">Usuarios</span>
            </div>
          </div>

          {/* Stat 3 */}
          <div className="flex items-center gap-3">
            <svg className="h-8 w-8 text-gold-400">
              <use xlinkHref="https://key-drop.com/web/KD/static/icons.svg?v=105#key2"></use>
            </svg>
            <div>
              <span className="block text-gold-400 font-semibold text-xl">
                536 780 625
              </span>
              <span className="block text-xs uppercase">Cajas Abiertas</span>
            </div>
          </div>

          {/* Stat 4 */}
          <div className="hidden xl:flex items-center gap-3">
            <svg className="h-8 w-8 text-gold-400">
              <use xlinkHref="https://key-drop.com/web/KD/static/icons.svg?v=105#upgradeCircle"></use>
            </svg>
            <div>
              <span className="block text-gold-400 font-semibold text-xl">
                164 113 143
              </span>
              <span className="block text-xs uppercase">Mejoras</span>
            </div>
          </div>

          {/* Stat 5 */}
          <div className="hidden md:flex items-center gap-3">
            <svg className="h-8 w-8 text-gold-400">
              <use xlinkHref="https://key-drop.com/web/KD/static/icons.svg?v=105#swords"></use>
            </svg>
            <div>
              <span className="block text-gold-400 font-semibold text-xl">
                50 606 656
              </span>
              <span className="block text-xs uppercase">Case Battles</span>
            </div>
          </div>
        </div>
      </div>

      {/* Métodos de pago */}
      <div className="border-b border-navy-700">
        <div className="container mx-auto flex justify-center gap-2 px-4 py-4 sm:px-6">
          <div className="w-1/5 flex items-center justify-center">
            <Image
              src="/images/logos/Mastercard.svg"
              alt="Mastercard"
              width={100}
              height={50}
              className=""
            />
          </div>

          <div className="w-1/5 flex items-center justify-center">
            <Image
              src="/images/logos/Trustly.svg"
              alt="Trustly"
              width={150}
              height={50}
              className=""
            />
          </div>

          <div className="w-1/5 flex items-center justify-center">
            <Image
              src="/images/logos/Visa.svg"
              alt="Visa"
              width={120}
              height={50}
              className=""
            />
          </div>

          <div className="w-1/5 flex items-center justify-center">
            <Image
              src="/images/logos/PayPal.svg"
              alt="Mastercard"
              width={150}
              height={50}
              className=""
            />
          </div>
        </div>
      </div>

      {/* Contenido del footer */}
      <div className="container mx-auto py-10 lg:flex lg:justify-between lg:gap-20">
        {/* Logo + redes */}
        <div className="flex flex-col gap-6">
          <img src="/images/logos/main-logo.svg" alt="Logo" />

          <div className="flex gap-3">
            <a
              href="https://instagram.com"
              target="_blank"
              className="p-2 bg-navy-700 rounded hover:text-white"
            >
              <svg className="h-5 w-5">
                <use xlinkHref="https://key-drop.com/web/KD/static/icons.svg?v=105#instagram"></use>
              </svg>
            </a>

            <a
              href="https://facebook.com"
              target="_blank"
              className="p-2 bg-navy-700 rounded hover:text-white"
            >
              <svg className="h-5 w-5">
                <use xlinkHref="https://key-drop.com/web/KD/static/icons.svg?v=105#facebook"></use>
              </svg>
            </a>

            <a
              href="https://discord.com"
              target="_blank"
              className="p-2 bg-navy-700 rounded hover:text-white"
            >
              <svg className="h-5 w-5">
                <use xlinkHref="https://key-drop.com/web/KD/static/icons.svg?v=105#discord"></use>
              </svg>
            </a>

            <a
              href="https://youtube.com"
              target="_blank"
              className="p-2 bg-navy-700 rounded hover:text-white"
            >
              <svg className="h-5 w-5">
                <use xlinkHref="https://key-drop.com/web/KD/static/icons.svg?v=105#youtube"></use>
              </svg>
            </a>
          </div>
        </div>

        {/* Links */}
        <div className="flex flex-wrap gap-10 text-xs mt-10 lg:mt-0">
          {/* Grupo 1 */}
          <div className="space-y-3">
            <h3 className="text-sm font-semibold">Atención al Cliente</h3>
            <ul className="space-y-2">
              <li>
                <a className="hover:text-gold-400" href="/provably-fair">
                  Demostrablemente Justo
                </a>
              </li>
              <li>
                <a className="hover:text-gold-400" href="/tos">
                  Condiciones del Servicio
                </a>
              </li>
              <li>
                <a className="hover:text-gold-400" href="/policy">
                  Política de Privacidad
                </a>
              </li>
              <li>
                <a className="hover:text-gold-400" href="/help">
                  Ayuda
                </a>
              </li>
              <li>
                <a
                  className="hover:text-gold-400"
                  href="https://help.key-drop.com/"
                >
                  FAQ
                </a>
              </li>
            </ul>
          </div>

          {/* Grupo 2 */}
          <div className="space-y-3">
            <h3 className="text-sm font-semibold">Mi Cuenta</h3>
            <ul className="space-y-2">
              <li>
                <a className="hover:text-gold-400" href="/panel/profile">
                  Mi Cuenta
                </a>
              </li>
              <li>
                <a
                  className="hover:text-gold-400"
                  href="/panel/profile/affiliate-system"
                >
                  Sistema de Afiliados
                </a>
              </li>
            </ul>
          </div>

          {/* Grupo 3 */}
          <div className="space-y-3">
            <h3 className="text-sm font-semibold">Servicios</h3>
            <ul className="space-y-2">
              <li>
                <a className="hover:text-gold-400" href="/daily-case">
                  Daily Case
                </a>
              </li>
              <li>
                <a className="hover:text-gold-400" href="/case-battle">
                  Case Battle
                </a>
              </li>
              <li>
                <a className="hover:text-gold-400" href="/skin-changer">
                  Skin Changer
                </a>
              </li>
              <li>
                <a className="hover:text-gold-400" href="/upgrader">
                  Upgrader
                </a>
              </li>
              <li>
                <a className="hover:text-gold-400" href="/contracts">
                  Contracts
                </a>
              </li>
              <li>
                <a className="hover:text-gold-400" href="/blog">
                  Blog
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>

      {/* Legal */}
      <div className="bg-navy-700 py-6">
        <div className="container mx-auto text-center text-xs lg:flex lg:justify-between lg:text-left">
          <p className="uppercase">
            All Rights Reserved. Powered by Steam. Not affiliated with Valve
            Corp.
            <br />
            Copyright © 2025 Key-Drop. All Rights Reserved.
          </p>

          <p className="uppercase mt-4 lg:mt-0 text-center lg:text-right">
            SECURITEAM LTD — MITSI BUILDING 3
            <br />
            Nicosia, Cyprus
          </p>
        </div>
      </div>
    </footer>
  );
}
