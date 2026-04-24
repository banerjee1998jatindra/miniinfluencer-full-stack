import { useForm } from '@inertiajs/react'

export default function Create() {
  const { data, setData, post, errors } = useForm({
    username: '',
  })

  return (
    <div className="p-6">
      <h1 className="text-xl mb-4">Add Profile</h1>

      <input
        className="border p-2"
        placeholder="@username"
        value={data.username}
        onChange={(e) => setData('username', e.target.value)}
      />

      {errors.username && (
        <div className="text-red-500">{errors.username}</div>
      )}

      <button
        onClick={() => post('/watchlist')}
        className="bg-green-500 text-white px-4 py-2 mt-3"
      >
        Add
      </button>
    </div>
  )
}