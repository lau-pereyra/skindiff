import Navbar from "@/components/Navbar";
import BottomNavbar from "@/components/BottomNavbar"
import "@/app/globals.css"

export default function RootLayout({children,}: Readonly<{children: React.ReactNode;}>) {
  return (
    <html lang="en">
      <body>
        <Navbar/>
        {children}
        <BottomNavbar/>
      </body>

    </html>
  );
}
