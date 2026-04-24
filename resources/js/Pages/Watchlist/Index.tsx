import AppLayout from "@/Layouts/AppLayout";
import { router } from "@inertiajs/react";
import { useState } from "react";

export default function Index({ profiles, filters }: any) {
  const [search, setSearch] = useState(filters.q || "");
  const [status, setStatus] = useState(filters.status || "");

  const applyFilters = () => {
    router.get("/watchlist", { q: search, status }, { preserveState: true });
  };

  const statusBadge = (status: string) => {
    const map: any = {
      pending: "bg-yellow-100 text-yellow-700",
      fetching: "bg-blue-100 text-blue-700",
      fetched: "bg-green-100 text-green-700",
      failed: "bg-red-100 text-red-700",
    };
    return (
      <span className={`px-2 py-1 rounded text-xs ${map[status]}`}>
        {status}
      </span>
    );
  };

  return (
    <AppLayout>

      <div className="flex items-center justify-between mb-6">
        <h2 className="text-2xl font-bold">Watchlist</h2>

        <button
          onClick={() => router.visit("/watchlist/create")}
          className="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow"
        >
          + Add Influencer
        </button>
      </div>

      {/* Filters */}
      <div className="bg-white p-4 rounded shadow mb-6 flex gap-3">
        <input
          className="border px-3 py-2 rounded w-64"
          placeholder="Search username"
          value={search}
          onChange={(e) => setSearch(e.target.value)}
        />

        <select
          className="border px-3 py-2 rounded"
          value={status}
          onChange={(e) => setStatus(e.target.value)}
        >
          <option value="">All</option>
          <option value="pending">Pending</option>
          <option value="fetching">Fetching</option>
          <option value="fetched">Fetched</option>
          <option value="failed">Failed</option>
        </select>

        <button
          onClick={applyFilters}
          className="bg-blue-600 text-white px-4 py-2 rounded"
        >
          Apply
        </button>
      </div>

      {/* Table */}
      <div className="bg-white rounded shadow overflow-hidden">
        <table className="w-full text-sm">
          <thead className="bg-gray-50 text-gray-600">
            <tr>
              <th className="p-3 text-left">Profile</th>
              <th>Status</th>
              <th>Followers</th>
              <th>Posts</th>
            </tr>
          </thead>
          <tbody>
            {profiles.data.map((p: any) => (
              <tr key={p.id} className="border-t hover:bg-gray-50">
                <td className="p-3">
                  <a
                    href={`/watchlist/${p.id}`}
                      onClick={(e) => {
                        e.preventDefault();
                        router.visit(`/watchlist/${p.id}`);
                      }}
                    className="font-medium text-blue-600"
                  >
                    @{p.username}
                  </a>
                </td>
                <td>{statusBadge(p.status)}</td>
                <td>{p.followers_count ?? "-"}</td>
                <td>{p.posts_count ?? "-"}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {/* Pagination */}
      <div className="mt-4 flex gap-2">
        {profiles.links.map((link: any, i: number) => (
          <button
            key={i}
            disabled={!link.url}
            onClick={() => link.url && router.visit(link.url)}
            className="px-3 py-1 border rounded bg-white"
            dangerouslySetInnerHTML={{ __html: link.label }}
          />
        ))}
      </div>
    </AppLayout>
  );
}