import React, { useState, useEffect } from "react";
import axios from "axios";

export default function Onboarding() {
    const [step, setStep] = useState(1);
    const [formData, setFormData] = useState({
        workHours: "",
        workHoursCustom: "",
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
            alert("Please select your work hours before continuing.");
            return;
        }
        if (step === 2 && !formData.productivityTime) {
            alert("Please select your most productive time before continuing.");
            return;
        }
        if (step === 3 && !formData.notificationPreference) {
            alert("Please select a notification preference before finishing.");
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
            const payload = { 
                ...formData, 
                workHours: formData.workHours === "flexible" ? formData.workHoursCustom : formData.workHours
            };
            await axios.post("/onboarding", payload);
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
                    <label className="block mb-1 font-medium">Select your typical work hours:</label>
                    <select
                        className="border p-2 w-full mb-3"
                        value={formData.workHours}
                        onChange={(e) => setFormData({ ...formData, workHours: e.target.value })}
                    >
                        <option value="">-- Select Work Hours --</option>
                        <option value="8:00–16:00">8:00 AM – 4:00 PM</option>
                        <option value="9:00–17:00">9:00 AM – 5:00 PM</option>
                        <option value="10:00–18:00">10:00 AM – 6:00 PM</option>
                        <option value="flexible">Flexible / Other</option>
                    </select>
                    {formData.workHours === "flexible" && (
                        <input
                            type="text"
                            className="border p-2 w-full mb-3"
                            placeholder="Enter your custom work hours"
                            value={formData.workHoursCustom}
                            onChange={(e) =>
                                setFormData({ ...formData, workHoursCustom: e.target.value })
                            }
                        />
                    )}
                </div>
            )}

            {step === 2 && (
                <div>
                    <h2 className="text-xl font-bold mb-3">Step 2: Productivity</h2>
                    <label className="block mb-1 font-medium">When are you most productive?</label>
                    <div className="space-y-2 mb-3">
                        {["Morning", "Afternoon", "Evening", "Night"].map((time) => (
                            <label key={time} className="inline-flex items-center">
                                <input
                                    type="radio"
                                    name="productivityTime"
                                    value={time}
                                    checked={formData.productivityTime === time}
                                    onChange={(e) => setFormData({ ...formData, productivityTime: e.target.value })}
                                    className="mr-2"
                                />
                                {time}
                            </label>
                        ))}
                    </div>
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
            >
                {step < 3 ? "Next" : "Finish"}
            </button>
        </div>
    );
}
