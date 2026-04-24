import AppLayout from "@/Layouts/AppLayout";
import { router } from "@inertiajs/react";

export default function Show({ profile }: any) {
  const refetch = () => {
    router.post(`/watchlist/${profile.id}/refetch`);
  };

  return (
    <AppLayout>
      {/* Header */}
      <div className="flex items-center gap-4 mb-6">
        <img
          src={profile.profile_picture}
          className="w-16 h-16 rounded-full"
        />
        <div>
          <h2 className="text-xl font-bold">@{profile.username}</h2>
          <p className="text-gray-500">{profile.bio}</p>
        </div>
      </div>

      {/* Stats */}
      <div className="grid grid-cols-3 gap-4 mb-6">
        <div className="bg-white p-4 rounded shadow text-center">
          <p className="text-gray-500 text-sm">Followers</p>
          <p className="text-xl font-bold">{profile.followers_count}</p>
        </div>
        <div className="bg-white p-4 rounded shadow text-center">
          <p className="text-gray-500 text-sm">Following</p>
          <p className="text-xl font-bold">{profile.following_count}</p>
        </div>
        <div className="bg-white p-4 rounded shadow text-center">
          <p className="text-gray-500 text-sm">Posts</p>
          <p className="text-xl font-bold">{profile.posts_count}</p>
        </div>
      </div>

      {/* Button */}
      <button
        onClick={refetch}
        className="bg-blue-600 text-white px-4 py-2 rounded mb-6"
      >
        Re-fetch Now
      </button>

      {/* Snapshots */}
      <div className="bg-white rounded shadow overflow-hidden">
        <table className="w-full text-sm">
          <thead className="bg-gray-50">
            <tr>
              <th className="p-3 text-left">Date</th>
              <th>Followers</th>
              <th>Posts</th>
              <th>Delta</th>
            </tr>
          </thead>
          <tbody>
            {profile.snapshots.map((s: any, i: number) => {
              const prev = profile.snapshots[i + 1];
              const delta = prev
                ? s.followers_count - prev.followers_count
                : 0;

              return (
                <tr key={s.id} className="border-t">
                  <td className="p-3">{s.fetched_at}</td>
                  <td>{s.followers_count}</td>
                  <td>{s.posts_count}</td>
                  <td
                    className={
                      delta >= 0 ? "text-green-600" : "text-red-600"
                    }
                  >
                    {delta >= 0 ? `+${delta}` : delta}
                  </td>
                </tr>
              );
            })}
          </tbody>
        </table>
      </div>
    </AppLayout>
  );
}