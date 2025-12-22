import { Head, Link } from '@inertiajs/react';

export default function Welcome({ auth }) {
    // const handleImageError = () => {
    //     document
    //         .getElementById('screenshot-container')
    //         ?.classList.add('!hidden');
    //     document.getElementById('docs-card')?.classList.add('!row-span-1');
    //     document
    //         .getElementById('docs-card-content')
    //         ?.classList.add('!flex-row');
    //     document.getElementById('background')?.classList.add('!hidden');
    // };

    return (
        <>
            <Head title="Welcome" />
                Hi 
                {/* <footer className="py-16 text-center text-sm text-black dark:text-white/70">
                    Laravel 
                </footer> */}

        </>
    );
}

/* 
import Navbar from "@/Components/landing/Navbar";
import Hero from "@/Components/landing/Hero";
import Features from "@/Components/landing/Features";
import Statistics from "@/Components/landing/Statistics";
import HowItWorks from "@/Components/landing/HowItWorks";
import Footer from "@/Components/landing/Footer";

export default function Welcome({ canLogin, canRegister }) {
    return (
        <main className="min-h-screen bg-background overflow-x-hidden">
        <Navbar canLogin={canLogin} canRegister={canRegister} />
        <Hero />
        <Features />
        <Statistics />
        <HowItWorks />
        <Footer />
        </main>
    );
}
*/