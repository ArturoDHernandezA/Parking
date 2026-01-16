import React, { useEffect, useState } from "react";
import { Routes, Route, Link, useNavigate } from "react-router-dom";
import { api, setToken } from "./api";
import Login from "./pages/Login";
import Dashboard from "./pages/Dashboard";
import Parking from "./pages/Parking";
import Incidents from "./pages/Incidents";
import Valet from "./pages/Valet";

export default function App() {
  const [user, setUser] = useState(null);
  const nav = useNavigate();

  useEffect(() => {
    const token = localStorage.getItem("token");
    if (token) setToken(token);
  }, []);

  async function loadMe() {
    try {
      const { data } = await api.get("/auth/me");
      setUser(data.user);
    } catch {
      setUser(null);
    }
  }

  useEffect(() => {
    loadMe();
  }, []);

  async function logout() {
    try { await api.post("/auth/logout"); } catch {}
    localStorage.removeItem("token");
    setToken(null);
    setUser(null);
    nav("/login");
  }

  if (!user) {
    return (
      <Routes>
        <Route path="/*" element={<Login onLogin={(u) => setUser(u)} />} />
      </Routes>
    );
  }

  return (
    <div style={{ padding: 16, fontFamily: "system-ui" }}>
      <header style={{ display: "flex", gap: 12, alignItems: "center" }}>
        <strong>Parking & Valet Suite</strong>
        <Link to="/">Dashboard</Link>
        <Link to="/parking">Parking</Link>
        <Link to="/incidents">Incidents</Link>
        <Link to="/valet">Valet</Link>
        <div style={{ marginLeft: "auto" }}>
          <span style={{ marginRight: 12 }}>Hola, {user.name}</span>
          <button onClick={logout}>Logout</button>
        </div>
      </header>

      <hr style={{ margin: "16px 0" }} />

      <Routes>
        <Route path="/" element={<Dashboard />} />
        <Route path="/parking" element={<Parking />} />
        <Route path="/incidents" element={<Incidents />} />
        <Route path="/valet" element={<Valet />} />
      </Routes>
    </div>
  );
}
