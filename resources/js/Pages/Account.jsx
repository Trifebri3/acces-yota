import React from 'react';
import { Head, usePage } from '@inertiajs/react';
import AccessLayout from '../Layouts/AccessLayout';

export default function Account({ loginHistory = [], allApps = [] }) {
    const { props } = usePage();
    const user = props.auth?.user;

    return (
        <AccessLayout>
            <Head title="Akun Saya" />
            <div className="space-y-6">
                <h1 className="text-2xl font-bold text-slate-900">Akun &amp; Hak Akses Internal</h1>
                <div className="grid md:grid-cols-2 gap-5">
                    <div className="rounded-2xl bg-white border border-slate-200/80 p-6 space-y-2">
                        <p className="text-xs font-bold uppercase text-slate-500">Identitas YOTA Core</p>
                        <p className="text-xl font-bold text-slate-900">{user.full_name}</p>
                        <p className="text-sm text-slate-600">{user.email}</p>
                        <p className="text-xs font-mono text-[#144D29] font-bold">YOTA ID: {user.yota_id}</p>
                        <p className="text-xs text-slate-600 pt-2">
                            Unit: <strong>{user.organization_unit}</strong> · Jabatan: <strong>{user.job_title}</strong>
                        </p>
                        <p className="text-xs text-slate-600">Role Internal: <strong className="uppercase">{user.internal_role}</strong></p>
                    </div>

                    <div className="rounded-2xl bg-white border border-slate-200/80 p-6 space-y-3">
                        <p className="text-xs font-bold uppercase text-slate-500">Aplikasi yang Diizinkan</p>
                        <div className="flex flex-wrap gap-2">
                            {allApps.map((app) => {
                                const allowed = user.internal_role === 'super_admin' || (user.granted_apps || []).includes(app.code);
                                return (
                                    <span
                                        key={app.code}
                                        className={`px-3 py-1.5 rounded-xl text-xs font-bold ${
                                            allowed ? 'bg-emerald-100 text-[#144D29]' : 'bg-slate-100 text-slate-400 line-through'
                                        }`}
                                    >
                                        {app.full_name}
                                    </span>
                                );
                            })}
                        </div>
                    </div>
                </div>

                <div className="rounded-2xl bg-white border border-slate-200/80 p-6 space-y-3">
                    <h2 className="font-bold text-slate-900">Riwayat Aktivitas Login</h2>
                    <div className="divide-y divide-slate-100 text-xs">
                        {loginHistory.map((item) => (
                            <div key={item.id} className="py-2.5 flex items-center justify-between gap-4">
                                <div>
                                    <p className="font-semibold text-slate-800">{item.auth_method} · IP {item.ip_address}</p>
                                    <p className="text-slate-500 truncate max-w-xl">{item.user_agent}</p>
                                </div>
                                <span className="text-slate-500 shrink-0">{new Date(item.logged_in_at).toLocaleString('id-ID')}</span>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </AccessLayout>
    );
}
