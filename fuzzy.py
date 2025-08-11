import sys
import json

# Fungsi keanggotaan fuzzy untuk IPK
def fuzzy_ipk(ipk):
    return {
        "rendah": max(0, min(1, (2.75 - ipk) / 0.5)) if ipk <= 2.75 else 0,
        "sedang": max(0, min((ipk - 2.5) / 0.25, (3.5 - ipk) / 0.25)) if 2.5 <= ipk <= 3.5 else 0,
        "tinggi": max(0, min(1, (ipk - 3.25) / 0.5)) if ipk >= 3.25 else 0
    }

# Fungsi keanggotaan fuzzy untuk Penghasilan
def fuzzy_penghasilan(penghasilan):
    return {
        "rendah": max(0, min(1, (3_000_000 - penghasilan) / 1_000_000)) if penghasilan <= 3_000_000 else 0,
        "sedang": max(0, min((penghasilan - 2_000_000) / 1_000_000, (5_000_000 - penghasilan) / 1_000_000)) if 2_000_000 <= penghasilan <= 5_000_000 else 0,
        "tinggi": max(0, min(1, (penghasilan - 4_000_000) / 1_000_000)) if penghasilan >= 4_000_000 else 0
    }

# Fungsi keanggotaan fuzzy untuk output Kelayakan
def fuzzy_kelayakan_layak(x):
    if 60 <= x <= 80:
        return (x - 60) / 20
    elif 80 < x <= 100:
        return (100 - x) / 20
    else:
        return 0

def fuzzy_kelayakan_dipertimbangkan(x):
    if 30 <= x <= 50:
        return (x - 30) / 20
    elif 50 < x <= 70:
        return (70 - x) / 20
    else:
        return 0

def fuzzy_kelayakan_tidak_layak(x):
    if 0 <= x <= 20:
        return x / 20
    elif 20 < x <= 40:
        return (40 - x) / 20
    else:
        return 0

# Fungsi defuzzifikasi (metode centroid)
def defuzzify(rules):
    numerator = 0
    denominator = 0
    for x in range(0, 101):
        μ = max(
            min(rules["Layak"], fuzzy_kelayakan_layak(x)),
            min(rules["Dipertimbangkan"], fuzzy_kelayakan_dipertimbangkan(x)),
            min(rules["Tidak Layak"], fuzzy_kelayakan_tidak_layak(x)),
        )
        numerator += x * μ
        denominator += μ
    return numerator / denominator if denominator != 0 else 0

# Aturan fuzzy Mamdani
def fuzzy_rules(ipk_fz, peng_fz):
    rules = {
        "Layak": 0,
        "Dipertimbangkan": 0,
        "Tidak Layak": 0
    }

    rules["Layak"] = max(
        min(ipk_fz["tinggi"], peng_fz["rendah"]),
        min(ipk_fz["tinggi"], peng_fz["sedang"]),
        min(ipk_fz["sedang"], peng_fz["rendah"])
    )
    rules["Dipertimbangkan"] = max(
        min(ipk_fz["sedang"], peng_fz["sedang"]),
        min(ipk_fz["tinggi"], peng_fz["tinggi"]),
        min(ipk_fz["rendah"], peng_fz["rendah"])
    )
    rules["Tidak Layak"] = max(
        min(ipk_fz["rendah"], peng_fz["tinggi"]),
        min(ipk_fz["rendah"], peng_fz["sedang"]),
        min(ipk_fz["sedang"], peng_fz["tinggi"])
    )

    return rules

# MAIN PROGRAM
try:
    data = json.load(sys.stdin)
    ipk = float(data['ipk'])
    penghasilan = int(data['penghasilan'])

    ipk_fz = fuzzy_ipk(ipk)
    peng_fz = fuzzy_penghasilan(penghasilan)

    rules = fuzzy_rules(ipk_fz, peng_fz)

    kelayakan_score = defuzzify(rules)

    if kelayakan_score >= 60:
        status = "Layak"
    elif kelayakan_score >= 40:
        status = "Dipertimbangkan"
    else:
        status = "Tidak Layak"

    print(json.dumps({
        "kelayakan": status,
        "skor": kelayakan_score
    }))

except Exception as e:
    print(json.dumps({"error": str(e)}))
