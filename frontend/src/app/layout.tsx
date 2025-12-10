import Navbar from "@/components/Navbar";
import BottomNavbar from "@/components/BottomNavbar";
import Footer from "@/components/Footer";
import { AuthProvider } from "@/app/context/AuthContext";
import { Toaster } from "sonner";

import "@/app/globals.css";

export default function RootLayout({
  children,
}: Readonly<{ children: React.ReactNode }>) {
  return (
    <html lang="en">
      <body className="bg-grey">
        <AuthProvider>
          <Navbar />
          <Toaster richColors position="top-center"/>
          {children}
          <BottomNavbar />
          <Footer />
        </AuthProvider>
      </body>
    </html>
  );
}
