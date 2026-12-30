import React from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import {
    Bell,
    Grid,
    LogIn,
    LogOut,
    ShieldCheck,
    User,
} from 'lucide-react';

export default function AccessLayout({ children }) {
    const { props, url } = usePage();
    const user = props.auth?.user ?? null;
    const unreadCount = props.unreadCount ?? 0;
    const demoAuthEnabled = Boolean(props.demoAuthEnabled);
    const currentPath = url.split('?')[0];
    const isActive = (href) => (href === '/' ? currentPath === '/' : currentPath.startsWith(href));

    if (!user) {
        return (
            <div className="min-h-screen bg-[#F4F6F3] text-slate-900 flex flex-col font-sans">
                <header className="bg-[#0D381E] text-white border-b border-white/10">
                    <div className="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
                        <div className="flex items-center gap-2.5">
                            <img src="/logo.png" alt="Yota Adiwidya Center" className="h-8 w-auto object-contain brightness-0 invert" />
                            <span className="h-6 w-px bg-white/25" />
                            <div>
                                <p className="font-extrabold tracking-wider text-sm leading-none">ACCESS</p>
                                <p className="text-[10px] text-emerald-200/85 mt-0.5">Internal Application Portal</p>
                            </div>
                        </div>
                        <a
                            href="/auth/login"
                            className="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-[#0D381E] text-xs font-bold hover:bg-emerald-50 transition"
                        >
                            <LogIn className="w-4 h-4" /> Masuk dengan Google (YOTA ID)
                        </a>
                    </div>
                </header>
                <main className="flex-1 flex items-center justify-center p-4 sm:p-8">
                    <div className="w-full max-w-4xl">{children}</div>
                </main>
            </div>
        );
    }

    const navItems = [
        { label: 'My Workspace', href: '/', icon: Grid },
        { label: 'Notifikasi', href: '/notifikasi', icon: Bell, badge: unreadCount },
        { label: 'Akun Saya', href: '/akun', icon: User },
        ...(user.is_admin ? [{ label: 'Internal Admin', href: '/admin', icon: ShieldCheck }] : []),
    ];

    return (
        <div className="min-h-screen bg-[#F4F6F3] text-slate-900 md:flex font-sans">
            <aside className="hidden md:flex md:w-[252px] md:flex-col md:fixed md:inset-y-0 bg-[#0D381E] text-white overflow-hidden select-none">
                <div className="px-5 pt-6 pb-5 flex items-center gap-2.5 border-b border-white/10">
                    <img src="/logo.png" alt="Yota Adiwidya Center" className="h-9 w-auto max-w-[110px] object-contain brightness-0 invert shrink-0" />
                    <div className="h-7 w-px bg-white/25 shrink-0" />
                    <div className="min-w-0">
                        <p className="font-extrabold tracking-wider text-base leading-none text-white">ACCESS</p>
                        <p className="text-[10px] text-emerald-200/85 mt-0.5 truncate">SIYOTA Internal</p>
                    </div>
                </div>

                <nav className="flex-1 px-3.5 py-4 space-y-1">
                    {navItems.map((item) => {
                        const Icon = item.icon;
                        return (
                            <Link
                                key={item.href}
                                href={item.href}
                                className={`flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition ${
                                    isActive(item.href)
                                        ? 'bg-[#1D6B3B] text-white shadow-sm'
                                        : 'text-emerald-100/80 hover:bg-white/10 hover:text-white'
                                }`}
                            >
                                <span className="flex items-center gap-3">
                                    <Icon className="w-[18px] h-[18px]" />
                                    {item.label}
                                </span>
                                {item.badge > 0 && (
                                    <span className="px-2 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-bold">
                                        {item.badge}
                                    </span>
                                )}
                            </Link>
                        );
                    })}
                </nav>

                <div className="p-4 space-y-2.5 border-t border-white/10">
                    <div className="rounded-xl bg-[#134928] p-3">
                        <p className="text-[11px] font-semibold text-emerald-200">Connected to YOTA Core</p>
                        <p className="text-xs font-bold text-white truncate mt-0.5">{user.full_name}</p>
                        <p className="text-[11px] font-mono text-emerald-300">{user.yota_id}</p>
                    </div>
                    <button
                        onClick={() => router.post('/auth/logout')}
                        className="w-full flex items-center justify-center gap-2 py-2 rounded-xl text-xs font-medium text-emerald-200/85 hover:bg-white/10 hover:text-white transition"
                    >
                        <LogOut className="w-3.5 h-3.5" /> Keluar Global
                    </button>
                </div>
            </aside>

            <div className="flex-1 md:pl-[252px] flex flex-col min-h-screen">
                <header className="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-emerald-100 px-4 py-2.5 md:px-8 flex items-center justify-between gap-3">
                    <div className="flex items-center gap-2.5">
                        <span className="inline-flex items-center px-2.5 py-1 rounded-full bg-[#E8F3EB] border border-emerald-200 text-[#0D381E] text-[11px] font-extrabold tracking-wide">
                            SIYOTA ACCESS
                        </span>
                        <p className="hidden sm:block text-xs text-slate-600 font-medium">
                            Pusat Identitas &amp; SSO Aplikasi · <span className="font-mono text-[#144D29]">access.siyota.or.id</span>
                        </p>
                    </div>
                    <div className="flex items-center gap-3">
                        <span className="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-[#144D29] text-xs font-semibold">
                            Core Connected
                        </span>
                        <Link href="/akun" className="h-8 w-8 rounded-full bg-[#144D29] text-white text-xs font-bold flex items-center justify-center">
                            {user.full_name?.slice(0, 2).toUpperCase()}
                        </Link>
                    </div>
                </header>

                <main className="flex-1 px-4 py-6 md:px-8 max-w-6xl w-full mx-auto">
                    {props.flash?.success && (
                        <div className="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-[#144D29] font-medium">
                            {props.flash.success}
                        </div>
                    )}
                    {props.flash?.error && (
                        <div className="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 font-medium">
                            {props.flash.error}
                        </div>
                    )}
                    {children}
                </main>
            </div>
        </div>
    );
}
