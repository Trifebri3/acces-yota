import React from 'react';
import { Head, router } from '@inertiajs/react';
import AccessLayout from '../Layouts/AccessLayout';

export default function Notifications({ notifications = [] }) {
    return (
        <AccessLayout>
            <Head title="Notifikasi" />
            <div className="space-y-5">
                <h1 className="text-2xl font-bold text-slate-900">Notifikasi Lintas Aplikasi</h1>
                <div className="space-y-3">
                    {notifications.length === 0 ? (
                        <div className="rounded-2xl bg-white border border-slate-200 p-8 text-center text-sm text-slate-500">
                            Belum ada notifikasi.
                        </div>
                    ) : (
                        notifications.map((n) => (
                            <div key={n.id} className={`rounded-2xl border p-5 flex items-center justify-between gap-4 ${n.read_at ? 'bg-white border-slate-200/80' : 'bg-emerald-50/50 border-emerald-200'}`}>
                                <div>
                                    <span className="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-[#144D29] text-white mr-2">{n.source_app}</span>
                                    <span className="font-bold text-slate-900">{n.title}</span>
                                    {n.body && <p className="text-sm text-slate-600 mt-1">{n.body}</p>}
                                </div>
                                <div className="flex items-center gap-2 shrink-0">
                                    {n.action_url && (
                                        <a href={n.action_url} className="px-3.5 py-2 rounded-xl bg-[#144D29] text-white text-xs font-bold">
                                            Buka
                                        </a>
                                    )}
                                    {!n.read_at && (
                                        <button
                                            onClick={() => router.post(`/notifikasi/${n.id}/baca`, {}, { preserveScroll: true })}
                                            className="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700"
                                        >
                                            Tandai Dibaca
                                        </button>
                                    )}
                                </div>
                            </div>
                        ))
                    )}
                </div>
            </div>
        </AccessLayout>
    );
}
