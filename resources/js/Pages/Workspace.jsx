import React, { useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import AccessLayout from '../Layouts/AccessLayout';
import {
    Bell,
    Clock,
    ExternalLink,
    FileText,
    FormInput,
    Globe,
    GraduationCap,
    Layers,
    Link2,
    Lock,
    Search,
    Star,
} from 'lucide-react';

const appIcons = {
    adm: FileText,
    p: Link2,
    form: FormInput,
    hub: Globe,
    edu: GraduationCap,
    os: Layers,
};

export default function Workspace({ apps = [], recentApps = [], notifications = [] }) {
    const { props } = usePage();
    const user = props.auth?.user ?? null;
    const demoAuthEnabled = Boolean(props.demoAuthEnabled);
    const [q, setQ] = useState('');

    if (!user) {
        return (
            <AccessLayout>
                <Head title="SIYOTA Internal Workspace — Access Portal" />
                <div className="rounded-3xl bg-gradient-to-br from-[#0D381E] via-[#144D29] to-[#1D6B3B] text-white p-8 sm:p-12 shadow-lg space-y-6">
                    <span className="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 text-emerald-100 text-xs font-bold">
                        <Lock className="w-3.5 h-3.5" /> SIYOTA INTERNAL · AUTHORIZED STAFF ONLY
                    </span>
                    <h1 className="text-3xl sm:text-4xl font-extrabold leading-tight">
                        One Identity. One Workspace.<br />Connected Applications.
                    </h1>
                    <p className="text-sm sm:text-base text-emerald-100/90 max-w-2xl leading-relaxed">
                        Pusat kendali akses internal tim eksekutif SIYOTA untuk masuk ke <strong>ADM</strong> (Surat Digital), <strong>P</strong> (Short Link), <strong>FORM</strong> (Form &amp; Workflow Engine), serta <strong>Hub, EDU, dan OS</strong> dengan satu YOTA ID.
                    </p>
                    <div className="flex flex-wrap gap-3 pt-2">
                        <a
                            href="/auth/login"
                            className="px-6 py-3 rounded-xl bg-white text-[#0D381E] text-sm font-bold hover:bg-emerald-50 transition shadow"
                        >
                            Masuk ke SIYOTA Access (Google YOTA ID) →
                        </a>
                        {demoAuthEnabled && (
                            <button
                                onClick={() => router.post('/auth/demo-login')}
                                className="px-5 py-3 rounded-xl bg-white/15 border border-white/25 text-white text-sm font-semibold hover:bg-white/25 transition"
                            >
                                Masuk Demo Eksekutif Lokal
                            </button>
                        )}
                    </div>
                </div>
            </AccessLayout>
        );
    }

    const filtered = apps.filter((a) =>
        `${a.name} ${a.full_name} ${a.tagline}`.toLowerCase().includes(q.trim().toLowerCase())
    );
    const favorites = filtered.filter((a) => a.is_favorite);

    return (
        <AccessLayout>
            <Head title="My Workspace" />
            <div className="space-y-6">
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-bold text-slate-900">My Workspace</h1>
                        <p className="text-sm text-slate-600">Pilih aplikasi untuk memulai pekerjaan dengan satu sesi SSO YOTA ID.</p>
                    </div>
                    <div className="relative w-full sm:w-72">
                        <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-3" />
                        <input
                            value={q}
                            onChange={(e) => setQ(e.target.value)}
                            placeholder="Cari aplikasi (ADM, P, FORM...)"
                            className="w-full rounded-xl bg-white border border-slate-200 pl-10 pr-4 py-2 text-sm focus:border-[#144D29] focus:outline-none"
                        />
                    </div>
                </div>

                {favorites.length > 0 && (
                    <section className="space-y-2.5">
                        <h2 className="text-xs font-bold uppercase tracking-wider text-slate-500">Favorit Saya</h2>
                        <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                            {favorites.map((app) => {
                                const Icon = appIcons[app.code] ?? Layers;
                                return (
                                    <a
                                        key={app.code}
                                        href={`/launch/${app.code}`}
                                        className="rounded-2xl bg-[#0D381E] text-white p-4 flex items-center justify-between hover:bg-[#144D29] transition shadow-sm"
                                    >
                                        <div className="flex items-center gap-3 min-w-0">
                                            <div className="h-10 w-10 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                                                <Icon className="w-5 h-5" />
                                            </div>
                                            <div className="min-w-0">
                                                <p className="font-bold text-sm truncate">{app.name}</p>
                                                <p className="text-[11px] text-emerald-200 truncate">{app.tagline}</p>
                                            </div>
                                        </div>
                                        <ExternalLink className="w-4 h-4 text-emerald-300 shrink-0" />
                                    </a>
                                );
                            })}
                        </div>
                    </section>
                )}

                <section className="space-y-3">
                    <h2 className="text-xs font-bold uppercase tracking-wider text-slate-500">Aplikasi Tersedia ({filtered.length})</h2>
                    <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        {filtered.map((app) => {
                            const Icon = appIcons[app.code] ?? Layers;
                            return (
                                <div key={app.code} className="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between gap-4 hover:border-[#144D29]/40 transition shadow-2xs">
                                    <div className="flex items-start justify-between gap-3">
                                        <div className="flex items-center gap-3.5">
                                            <div className="h-12 w-12 rounded-2xl bg-[#E8F3EB] text-[#144D29] flex items-center justify-center shrink-0">
                                                <Icon className="w-6 h-6" />
                                            </div>
                                            <div>
                                                <span className="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                                                    {app.category}
                                                </span>
                                                <h3 className="font-extrabold text-base text-slate-900 mt-1">{app.full_name}</h3>
                                                <p className="text-xs text-slate-500">{app.tagline}</p>
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            onClick={() => router.post(`/apps/${app.code}/favorite`, {}, { preserveScroll: true })}
                                            className={`p-1.5 rounded-lg transition ${app.is_favorite ? 'text-amber-500 bg-amber-50' : 'text-slate-400 hover:bg-slate-100'}`}
                                            title="Tandai Favorit"
                                        >
                                            <Star className={`w-4 h-4 ${app.is_favorite ? 'fill-current' : ''}`} />
                                        </button>
                                    </div>

                                    <div className="flex items-center justify-between pt-2 border-t border-slate-100">
                                        <span className="text-[11px] text-slate-400 flex items-center gap-1">
                                            <Clock className="w-3.5 h-3.5" />
                                            {app.last_opened_at ? `Dibuka ${app.last_opened_at}` : 'Siap dibuka'}
                                        </span>
                                        <a
                                            href={`/launch/${app.code}`}
                                            className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#144D29] text-white text-xs font-bold hover:bg-[#0D381E] transition"
                                        >
                                            Buka <ExternalLink className="w-3.5 h-3.5" />
                                        </a>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </section>

                {notifications.length > 0 && (
                    <section className="rounded-2xl bg-white border border-slate-200/80 p-5 space-y-3">
                        <div className="flex items-center justify-between">
                            <h2 className="font-bold text-slate-900 flex items-center gap-2">
                                <Bell className="w-4 h-4 text-[#144D29]" /> Notifikasi Lintas Aplikasi
                            </h2>
                            <Link href="/notifikasi" className="text-xs font-semibold text-[#144D29] hover:underline">
                                Lihat Semua →
                            </Link>
                        </div>
                        <div className="space-y-2">
                            {notifications.map((n) => (
                                <div key={n.id} className="p-3 rounded-xl bg-[#F4F6F3] flex items-center justify-between gap-3">
                                    <div>
                                        <span className="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-emerald-100 text-[#144D29] mr-2">
                                            {n.source_app}
                                        </span>
                                        <span className="text-sm font-semibold text-slate-900">{n.title}</span>
                                        {n.body && <p className="text-xs text-slate-600 mt-0.5">{n.body}</p>}
                                    </div>
                                    {n.action_url && (
                                        <a href={n.action_url} className="text-xs font-bold text-[#144D29] shrink-0 hover:underline">
                                            Buka →
                                        </a>
                                    )}
                                </div>
                            ))}
                        </div>
                    </section>
                )}
            </div>
        </AccessLayout>
    );
}
