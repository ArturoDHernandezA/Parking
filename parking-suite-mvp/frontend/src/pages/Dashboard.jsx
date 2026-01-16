import React, { useEffect, useState } from "react";
import { api } from "../api";

export default function Dashboard() {
  const [branches, setBranches] = useState([]);
  const [branchId, setBranchId] = useState("");
  const [date, setDate] = useState(() => new Date().toISOString().slice(0, 10));
  const [report, setReport] = useState(null);

  useEffect(() => {
    (async () => {
      const { data } = await api.get("/branches");
      setBranches(data);
      if (data?.[0]) setBranchId(String(data[0].id));
    })();
  }, []);

  async function loadReport() {
    if (!branchId) return;
    const { data } = await api.post("/reports/daily", { branch_id: Number(branchId), date });
    setReport(data);
  }

  useEffect(() => {
    loadReport();
  }, [branchId, date]);

  return (
    <div>
      <h2>Dashboard</h2>

      <div style={{ display: "flex", gap: 8, alignItems: "center" }}>
        <select value={branchId} onChange={(e) => setBranchId(e.target.value)}>
          {branches.map((b) => (
            <option key={b.id} value={b.id}>
              {b.name}
            </option>
          ))}
        </select>

        <input type="date" value={date} onChange={(e) => setDate(e.target.value)} />
        <button onClick={loadReport}>Refresh</button>
      </div>

      {report && (
        <div style={{ marginTop: 16, padding: 12, border: "1px solid #ddd", borderRadius: 8 }}>
          <div>
            <b>Date:</b> {report.date}
          </div>
          <div>
            <b>Open sessions:</b> {report.count_open}
          </div>
          <div>
            <b>Closed sessions:</b> {report.count_closed}
          </div>
          <div>
            <b>Total amount:</b> ${report.total_amount}
          </div>
        </div>
      )}
    </div>
  );
}
