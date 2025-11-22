import React, { useState, useEffect } from "react";
import axios from "axios";

export default function Onboarding() {
    const [step, setStep] = useState(1);
    const [formData, setFormData] = useState({
        workHours: "",
        productivityTime: "",
        notificationPreference: "",
        useLocation: false,
        habits: [],
    });

    useEffect(() => {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (token) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
        }
    }, []);

    const handleNext = () => {
        if (step === 1 && !formData.workHours) {
            alert("Please fill in your work hours before continuing."); 
            return;
        }
        if (step < 3) {
            setStep(step + 1);
        } else {
            handleSubmit();
        }
    };

    const handleSubmit = async () => {
        try {
            await axios.post("/onboarding", formData); 
            window.location.href = "/dashboard";
        } catch (error) {
            console.error(error);
            alert("Something went wrong while saving your preferences.");
        }
    };

    return (
        <div className="max-w-lg mx-auto p-6">
            {step === 1 && (
                <div>
                    <h2 className="text-xl font-bold mb-3">Step 1: Work Info</h2>
                    <input
                        className="border p-2 w-full mb-3"
                        type="text"
                        placeholder="Typical work hours (e.g. 9am–5pm)"
                        value={formData.workHours}
                        onChange={(e) => setFormData({ ...formData, workHours: e.target.value })}
                    />
                </div>
            )}

            {step === 2 && (
                <div>
                    <h2 className="text-xl font-bold mb-3">Step 2: Productivity</h2>
                    <input
                        className="border p-2 w-full mb-3"
                        type="text"
                        placeholder="When are you most productive?"
                        value={formData.productivityTime}
                        onChange={(e) =>
                            setFormData({ ...formData, productivityTime: e.target.value })
                        }
                    />
                </div>
            )}

            {step === 3 && (
                <div>
                    <h2 className="text-xl font-bold mb-3">Step 3: Notifications</h2>
                    <select
                        className="border p-2 w-full mb-3"
                        value={formData.notificationPreference}
                        onChange={(e) =>
                            setFormData({ ...formData, notificationPreference: e.target.value })
                        }
                    >
                        <option value="">Select notification style</option>
                        <option value="minimal">Minimal</option>
                        <option value="moderate">Moderate</option>
                        <option value="frequent">Frequent</option>
                    </select>
                </div>
            )}

            <button
                onClick={handleNext}
                className="bg-blue-500 text-white px-4 py-2 rounded"
                disabled={
                    (step === 1 && !formData.workHours) ||
                    (step === 2 && !formData.productivityTime) ||
                    (step === 3 && !formData.notificationPreference)
                }
            >
                {step < 3 ? "Next" : "Finish"}
            </button>
        </div>
    );
}
