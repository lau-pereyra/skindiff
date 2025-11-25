import Navbar from "@/components/Navbar";
import BottomNavbar from "@/components/BottomNavbar"
import Footer from "@/components/Footer"
import "@/app/globals.css"

export default function RootLayout({children,}: Readonly<{children: React.ReactNode;}>) {
  return (
    <html lang="en">
      <body className="bg-grey">
        <Navbar/>
        {children}
        <BottomNavbar/>
      <Footer/>
      </body>
    </html>
  );
}
