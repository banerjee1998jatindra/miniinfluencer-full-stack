import { ReactNode } from "react";

export default function AppLayout({ children }: { children: ReactNode }) {
  return (
    <div className="min-h-screen bg-gray-100">
      {/* Header */}
      <header className="bg-white shadow">
        <div className="max-w-7xl mx-auto px-6 py-4 flex justify-between">
          <h1 className="text-lg font-semibold">MiniInfluencer</h1>
          <span className="text-sm text-gray-500">Admin Panel</span>
        </div>
      </header>

      {/* Content */}
      <main className="max-w-7xl mx-auto p-6">{children}</main>
    </div>
  );
}