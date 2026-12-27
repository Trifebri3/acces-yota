import React, { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import AccessLayout from '../Layouts/AccessLayout';

export default function Admin({ users = [], allApps = [], roleOptions = [] }) {
    const [drafts, setDrafts] = useState(
        Object.fromEntries(
            users.map((u) => [
                u.id,
                {
                    internal_role: u.internal_role,
                    account_status: u.account_status,
                    granted_apps: u.granted_apps || [],
                },
            ])
        )
    );

    const toggleApp = (userId, code) => {
        setDrafts((prev) => {
            const cur = prev[userId].granted_apps || [];
            const next = cur.includes(code) ? cur.filter((c) => c !== code) : [...cur, code];
            return { ...prev, [userId]: { ...prev[userId], granted_apps: next } };
        });
    };

    const save = (userId) => {
        router.patch(`/admin/users/${userId}`, drafts[userId], { preserveScroll: true });
    };

    return (
        <AccessLayout>
            <Head title="Internal Administration" />
            <div className="space-y-5">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Internal Administration</h1>
                    <p className="text-sm text-slate-600">Kelola pengguna internal, role, status akun, dan hak akses ke ADM, P, FORM, Hub, EDU, serta OS.</p>
                </div>

                <div className="space-y-4">
                    {users.map((u) => {
                        const d = drafts[u.id];
                        return (
                            <div key={u.id} className="rounded-2xl bg-white border border-slate-200/80 p-5 space-y-4">
                                <div className="flex flex-col md:flex-row md:items-center justify-between gap-3">
                                    <div>
                                        <p className="font-bold text-slate-900">{u.full_name} <span className="font-mono text-xs text-[#144D29]">({u.yota_id})</span></p>
                                        <p className="text-xs text-slate-500">{u.email} · {u.organization_unit}</p>
                                    </div>
                                    <div className="flex flex-wrap items-center gap-2">
                                        <select
                                            value={d.internal_role}
                                            onChange={(e) => setDrafts((p) => ({ ...p, [u.id]: { ...p[u.id], internal_role: e.target.value } }))}
                                            className="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-semibold"
                                        >
                                            {roleOptions.map((r) => (
                                                <option key={r.value} value={r.value}>{r.label}</option>
                                            ))}
                                        </select>
                                        <select
                                            value={d.account_status}
                                            onChange={(e) => setDrafts((p) => ({ ...p, [u.id]: { ...p[u.id], account_status: e.target.value } }))}
                                            className="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-semibold"
                                        >
                                            <option value="active">Active</option>
                                            <option value="suspended">Suspended</option>
                                            <option value="deactivated">Deactivated</option>
                                        </select>
                                        <button
                                            onClick={() => save(u.id)}
                                            className="px-4 py-1.5 rounded-xl bg-[#144D29] text-white text-xs font-bold hover:bg-[#0D381E]"
                                        >
                                            Simpan Akses
                                        </button>
                                    </div>
                                </div>

                                <div className="flex flex-wrap gap-2 pt-2 border-t border-slate-100">
                                    {allApps.map((app) => {
                                        const active = d.granted_apps.includes(app.code);
                                        return (
                                            <button
                                                key={app.code}
                                                type="button"
                                                onClick={() => toggleApp(u.id, app.code)}
                                                className={`px-3 py-1.5 rounded-xl text-xs font-bold border transition ${
                                                    active
                                                        ? 'bg-[#E8F3EB] border-[#144D29] text-[#144D29]'
                                                        : 'bg-slate-50 border-slate-200 text-slate-400'
                                                }`}
                                            >
                                                {active ? '✓ ' : '+ '}{app.name}
                                            </button>
                                        );
                                    })}
                                </div>
                            </div>
                        );
                    })}
                </div>
            </div>
        </AccessLayout>
    );
}
