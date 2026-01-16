import React, { useEffect, useState } from "react";
import { api } from "../api";

export default function Valet() {
  const [branches, setBranches] = useState([]);
  const [branchId, setBranchId] = useState("");
  const [plate, setPlate] = useState("");
  const [receivedBy, setReceivedBy] = useState("Staff 1");
  const [items, setItems] = useState([]);

  async function load() {
    const { data } = await api.get("/valet", { params: { branch_id: branchId || undefined } });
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

  async function createTicket(e) {
    e.preventDefault();
    await api.post("/valet", { branch_id: Number(branchId), plate, received_by: receivedBy });
    setPlate("");
    await load();
  }

  async function deliver(id) {
    await api.post(`/valet/${id}/deliver`, { delivered_by: receivedBy });
    await load();
  }

  return (
    <div>
      <h2>Valet</h2>

      <div style={{ display: "flex", gap: 8, alignItems: "center" }}>
        <select value={branchId} onChange={(e) => setBranchId(e.target.value)}>
          {branches.map((b) => (
            <option key={b.id} value={b.id}>
              {b.name}
            </option>
          ))}
        </select>
        <input value={receivedBy} onChange={(e) => setReceivedBy(e.target.value)} placeholder="Employee name" />
      </div>

      <form onSubmit={createTicket} style={{ marginTop: 12, display: "flex", gap: 8 }}>
        <input value={plate} onChange={(e) => setPlate(e.target.value)} placeholder="Plate" />
        <button type="submit">Create Ticket</button>
      </form>

      <table width="100%" cellPadding="8" style={{ marginTop: 16, borderCollapse: "collapse" }}>
        <thead>
          <tr style={{ textAlign: "left", borderBottom: "1px solid #ddd" }}>
            <th>Code</th>
            <th>Plate</th>
            <th>Status</th>
            <th>Received</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          {items.map((it) => (
            <tr key={it.id} style={{ borderBottom: "1px solid #f1f1f1" }}>
              <td>{it.ticket_code}</td>
              <td>{it.plate}</td>
              <td>{it.status}</td>
              <td>{new Date(it.received_at).toLocaleString()}</td>
              <td>
                {it.status === "HOLDING" ? (
                  <button onClick={() => deliver(it.id)}>Deliver</button>
                ) : (
                  <small>Delivered</small>
                )}
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
