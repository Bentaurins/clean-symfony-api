import json
import csv
import math
import statistics as st
from pathlib import Path

import sys

base = Path(sys.argv[1]).resolve() if len(sys.argv) > 1 else Path.home() / "tcc-evidencias" / "k6"

def percentile(values, p):
    values = sorted(values)
    index = (len(values) - 1) * p
    lower = math.floor(index)
    upper = math.ceil(index)

    return values[lower] + (
        values[upper] - values[lower]
    ) * (index - lower)

def calculate(values):
    return {
        "n": len(values),
        "media_ms": round(st.mean(values), 4),
        "mediana_ms": round(st.median(values), 4),
        "desvio_padrao_ms": round(st.stdev(values), 4),
        "minimo_ms": round(min(values), 4),
        "maximo_ms": round(max(values), 4),
        "p95_ms": round(percentile(values, 0.95), 4)
    }

series = []
consolidado = []

for framework in ["symfony", "laravel"]:
    for route in ["GET", "POST"]:

        pooled = []
        means = []

        for number in range(1, 4):

            path = base / (
                f"{framework}-{route}-serie-{number}-dados.json"
            )

            durations = []
            failures = []
            checks = []
            iterations = 0
            requests = 0

            with path.open(encoding="utf-8-sig") as file:
                for line in file:
                    obj = json.loads(line)

                    if obj.get("type") != "Point":
                        continue

                    metric = obj["metric"]
                    value = obj["data"]["value"]

                    if metric == "http_req_duration":
                        durations.append(value)
                    elif metric == "http_req_failed":
                        failures.append(value)
                    elif metric == "checks":
                        checks.append(value)
                    elif metric == "iterations":
                        iterations += value
                    elif metric == "http_reqs":
                        requests += value

            expected_checks = 4000 if route == "GET" else 2000

            if (
                len(durations) != 1000
                or iterations != 1000
                or requests != 1000
                or len(failures) != 1000
                or any(v != 0 for v in failures)
                or len(checks) != expected_checks
                or any(v != 1 for v in checks)
            ):
                raise RuntimeError(
                    f"Serie invalida: {path.name}"
                )

            result = {
                "framework": framework,
                "rota": route,
                "serie": number,
                **calculate(durations),
                "falhas_http": int(sum(failures)),
                "checks_aprovados": int(sum(checks))
            }

            series.append(result)
            pooled.extend(durations)
            means.append(st.mean(durations))

            print(
                f"VALIDADO: {framework} {route} "
                f"serie {number} | "
                f"n={len(durations)} | "
                f"media={st.mean(durations):.4f} ms"
            )

        result = {
            "framework": framework,
            "rota": route,
            **calculate(pooled),
            "cv_entre_series_pct": round(
                100 * st.stdev(means) / st.mean(means), 4
            ),
            "falhas_http": 0
        }

        consolidado.append(result)

def save_csv(name, rows):
    with (base / name).open(
        "w", newline="", encoding="utf-8-sig"
    ) as file:
        writer = csv.DictWriter(
            file, fieldnames=list(rows[0].keys())
        )
        writer.writeheader()
        writer.writerows(rows)

save_csv("estatisticas-por-serie.csv", series)
save_csv("estatisticas-consolidadas.csv", consolidado)

with (base / "estatisticas-completas.json").open(
    "w", encoding="utf-8"
) as file:
    json.dump({
        "series": series,
        "consolidado": consolidado
    }, file, indent=4)

print("\n=== RESULTADOS CONSOLIDADOS ===\n")

for row in consolidado:
    print(json.dumps(row, indent=4))

print("\nTotal de series validas:", len(series))
print("Total de medicoes:", sum(r["n"] for r in series))
print("Total de falhas HTTP:", sum(r["falhas_http"] for r in series))
print("Arquivos estatisticos gerados com sucesso.")
