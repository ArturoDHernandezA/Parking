import React, { useEffect, useState } from "react";
import { api } from "../api";

export default function Parking() {
  const [branches, setBranches] = useState([]);
  const [branchId, setBranchId] = useState("");
  const [plate, setPlate] = useState("");
  const [vehicleType, setVehicleType] = useState("car");
  const [rate, setRate] = useState(30);
  const [items, setItems] = useState([]);

  async function load() {
    const { data } = await api.get("/parking-sessions", {
      params: { branch_id: branchId || undefined },
    });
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

  async function createSession(e) {
    e.preventDefault();
    await api.post("/parking-sessions", {
      branch_id: Number(branchId),
      plate,
      vehicle_type: vehicleType,
    });
    setPlate("");
    await load();
  }

  async function closeSession(id) {
    await api.post(`/parking-sessions/${id}/close`, { rate_per_hour: Number(rate) });
    await load();
  }

  return (
    <div>
      <h2>Parking</h2>

      <div style={{ display: "flex", gap: 8, alignItems: "center" }}>
        <select value={branchId} onChange={(e) => setBranchId(e.target.value)}>
          {branches.map((b) => (
            <option key={b.id} value={b.id}>
              {b.name}
            </option>
          ))}
        </select>

        <label style={{ marginLeft: 8 }}>Rate/hr:</label>
        <input style={{ width: 90 }} value={rate} onChange={(e) => setRate(e.target.value)} />
      </div>

      <form onSubmit={createSession} style={{ marginTop: 12, display: "flex", gap: 8 }}>
        <input value={plate} onChange={(e) => setPlate(e.target.value)} placeholder="Plate" />
        <select value={vehicleType} onChange={(e) => setVehicleType(e.target.value)}>
          <option value="car">car</option>
          <option value="moto">moto</option>
        </select>
        <button type="submit">Enter</button>
      </form>

      <h3 style={{ marginTop: 16 }}>Latest</h3>
      <table width="100%" cellPadding="8" style={{ borderCollapse: "collapse" }}>
        <thead>
          <tr style={{ textAlign: "left", borderBottom: "1px solid #ddd" }}>
            <th>Plate</th>
            <th>Status</th>
            <th>Entered</th>
            <th>Amount</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          {items.map((it) => (
            <tr key={it.id} style={{ borderBottom: "1px solid #f1f1f1" }}>
              <td>{it.plate}</td>
              <td>{it.status}</td>
              <td>{new Date(it.entered_at).toLocaleString()}</td>
              <td>{it.amount ?? "-"}</td>
              <td>
                {it.status === "OPEN" ? (
                  <button onClick={() => closeSession(it.id)}>Exit</button>
                ) : (
                  <small>Closed</small>
                )}
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
