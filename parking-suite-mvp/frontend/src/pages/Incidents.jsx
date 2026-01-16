import React, { useEffect, useState } from "react";
import { api } from "../api";

export default function Incidents() {
  const [branches, setBranches] = useState([]);
  const [branchId, setBranchId] = useState("");
  const [type, setType] = useState("damage");
  const [description, setDescription] = useState("");
  const [items, setItems] = useState([]);

  async function load() {
    const { data } = await api.get("/incidents", { params: { branch_id: branchId || undefined } });
    setItems(data.data);
  }

  useEffect(() => {
    (async () => {
      const { data } = await api.get("/branches");
      setBranches(data);
      if (data?.[0]) setBranchId(String(data[0].id));
    })();
  }, []);

  useEffect(() => {
    if (branchId) load();
  }, [branchId]);

  async function createIncident(e) {
    e.preventDefault();
    await api.post("/incidents", {
      branch_id: Number(branchId),
      type,
      description,
    });
    setDescription("");
    await load();
  }

  async function resolve(id) {
    await api.post(`/incidents/${id}/resolve`);
    await load();
  }

  return (
    <div>
      <h2>Incidents</h2>

      <select value={branchId} onChange={(e) => setBranchId(e.target.value)}>
        {branches.map((b) => (
          <option key={b.id} value={b.id}>
            {b.name}
          </option>
        ))}
      </select>

      <form onSubmit={createIncident} style={{ marginTop: 12, display: "grid", gap: 8, maxWidth: 520 }}>
        <select value={type} onChange={(e) => setType(e.target.value)}>
          <option value="damage">damage</option>
          <option value="complaint">complaint</option>
          <option value="security">security</option>
        </select>
        <textarea value={description} onChange={(e) => setDescription(e.target.value)} placeholder="Describe incident..." />
        <button type="submit">Create</button>
      </form>

      <ul style={{ marginTop: 16 }}>
        {items.map((it) => (
          <li key={it.id} style={{ marginBottom: 10 }}>
            <b>{it.type}</b> — {it.status}
            <div style={{ opacity: 0.9 }}>{it.description}</div>
            {it.status === "OPEN" && <button onClick={() => resolve(it.id)}>Resolve</button>}
          </li>
        ))}
      </ul>
    </div>
  );
}
