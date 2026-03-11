import React, { useState, useEffect } from 'react'
import axios from 'axios'
import { motion, AnimatePresence } from 'framer-motion'
import { AlertCircle, CheckCircle2, Info, ChevronRight, RefreshCw, LogOut } from 'lucide-react'

const API_BASE = 'http://localhost:8080/api'

const App = () => {
    const [step, setStep] = useState('intro') // intro, questions, result, loading
    const [questions, setQuestions] = useState([])
    const [currentQuestionIndex, setCurrentQuestionIndex] = useState(0)
    const [answers, setAnswers] = useState([]) // array of option IDs
    const [result, setResult] = useState(null)
    const [loading, setLoading] = useState(false)

    const startScreening = async () => {
        setLoading(true)
        try {
            const resp = await axios.get(`${API_BASE}/questions`)
            setQuestions(resp.data)
            setStep('questions')
        } catch (err) {
            console.error(err)
            alert('Gagal mengambil data pertanyaan. Pastikan backend berjalan.')
        } finally {
            setLoading(false)
        }
    }

    const handleAnswer = (optionId) => {
        const newAnswers = [...answers, optionId]
        setAnswers(newAnswers)

        if (currentQuestionIndex < questions.length - 1) {
            setCurrentQuestionIndex(prev => prev + 1)
        } else {
            submitScreening(newAnswers)
        }
    }

    const submitScreening = async (finalAnswers) => {
        setLoading(true)
        setStep('loading')
        try {
            const resp = await axios.post(`${API_BASE}/submit`, { answers: finalAnswers })
            setResult(resp.data)
            setStep('result')
        } catch (err) {
            console.error(err)
            alert('Gagal mengirim jawaban.')
            setStep('questions')
        } finally {
            setLoading(false)
        }
    }

    const reset = () => {
        setStep('intro')
        setAnswers([])
        setCurrentQuestionIndex(0)
        setResult(null)
    }

    return (
        <div className="flex flex-col items-center justify-center py-10 px-4 min-h-screen">
            <AnimatePresence mode="wait">
                {step === 'intro' && (
                    <motion.div
                        key="intro"
                        initial={{ opacity: 0, y: 20 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={{ opacity: 0, y: -20 }}
                        className="card max-w-2xl w-full text-center"
                    >
                        <div className="flex justify-center mb-6">
                            <div className="p-4 bg-blue-500/20 rounded-full">
                                <Info className="w-12 h-12 text-blue-400" />
                            </div>
                        </div>
                        <h1>Screening Kecanduan Pornografi</h1>
                        <p className="text-slate-300 mt-10 text-lg">
                            Website ini adalah alat bantu deteksi dini untuk mengetahui tingkat kecenderungan kecanduan pornografi.
                            Hasil dari screening ini bersifat edukatif dan bukan merupakan diagnosis medis final.
                        </p>
                        <div className="mt-10 flex flex-col gap-4">
                            <button onClick={startScreening} className="w-full text-lg py-4 flex items-center justify-center gap-4">
                                Mulai Screening <ChevronRight className="w-5 h-5" />
                            </button>
                            <p className="text-slate-500 text-sm">Proses hanya membutuhkan waktu sekitar 2-3 menit.</p>
                        </div>
                    </motion.div>
                )}

                {step === 'questions' && questions[currentQuestionIndex] && (
                    <motion.div
                        key="questions"
                        initial={{ opacity: 0, x: 50 }}
                        animate={{ opacity: 1, x: 0 }}
                        exit={{ opacity: 0, x: -50 }}
                        className="card max-w-2xl w-full"
                    >
                        <div className="flex justify-between items-center mb-8">
                            <span className="text-blue-400 font-semibold tracking-wider uppercase text-sm">
                                Pertanyaan {currentQuestionIndex + 1} dari {questions.length}
                            </span>
                            <div className="w-1/2 h-2 bg-slate-700 rounded-full overflow-hidden">
                                <div
                                    className="h-full bg-blue-500 transition-all duration-300"
                                    style={{ width: `${((currentQuestionIndex + 1) / questions.length) * 100}%` }}
                                ></div>
                            </div>
                        </div>

                        <h2 className="text-white mb-8">
                            {questions[currentQuestionIndex].question_text}
                        </h2>

                        <div className="grid gap-4">
                            {questions[currentQuestionIndex].options.map((opt) => (
                                <button
                                    key={opt.id}
                                    onClick={() => handleAnswer(opt.id)}
                                    className="btn-secondary text-left py-4 px-6"
                                >
                                    {opt.option_text}
                                </button>
                            ))}
                        </div>
                    </motion.div>
                )}

                {step === 'loading' && (
                    <motion.div
                        key="loading"
                        initial={{ opacity: 0 }}
                        animate={{ opacity: 1 }}
                        className="text-center"
                    >
                        <RefreshCw className="w-12 h-12 text-blue-500 animate-spin mx-auto mb-6" />
                        <p className="text-xl text-slate-300">Menganalisis hasil Anda...</p>
                    </motion.div>
                )}

                {step === 'result' && result && (
                    <motion.div
                        key="result"
                        initial={{ opacity: 0, scale: 0.9 }}
                        animate={{ opacity: 1, scale: 1 }}
                        className="card max-w-3xl w-full"
                    >
                        <div className="text-center mb-8">
                            <div className="flex justify-center mb-6">
                                {result.result.category === 'Tinggi' ? (
                                    <AlertCircle className="w-16 h-16 text-red-400" />
                                ) : (
                                    <CheckCircle2 className="w-16 h-16 text-green-400" />
                                )}
                            </div>
                            <h2 className="text-white mb-2">Hasil Screening</h2>
                            <div className={`inline-block px-4 py-1 rounded-full text-sm font-bold uppercase tracking-widest ${result.result.category === 'Tinggi' ? 'bg-red-500/20 text-red-400' :
                                    result.result.category === 'Sedang' ? 'bg-yellow-500/20 text-yellow-400' :
                                        'bg-green-500/20 text-green-400'
                                }`}>
                                Kategori: {result.result.category} (Skor: {result.total_score})
                            </div>
                        </div>

                        <div className="grid gap-6">
                            <div className="p-6 bg-slate-800/50 rounded-2xl border border-slate-700">
                                <h3 className="text-blue-400 font-semibold mb-2">Deskripsi Kondisi:</h3>
                                <p className="text-slate-200">{result.result.description}</p>
                            </div>

                            <div className="p-6 bg-indigo-500/10 rounded-2xl border border-indigo-500/20">
                                <h3 className="text-indigo-400 font-semibold mb-2">Rekomendasi Utama:</h3>
                                <p className="text-slate-200">{result.result.recommendation}</p>
                            </div>
                        </div>

                        <div className="mt-10 flex gap-4">
                            <button onClick={reset} className="flex-1 btn-secondary flex items-center justify-center gap-2">
                                <RefreshCw className="w-4 h-4" /> Ulangi
                            </button>
                            <button onClick={() => window.location.reload()} className="flex-1 flex items-center justify-center gap-2">
                                <LogOut className="w-4 h-4" /> Selesai
                            </button>
                        </div>
                    </motion.div>
                )}
            </AnimatePresence>

            <footer className="mt-10 text-slate-500 text-sm">
                &copy; 2025 Expert System Screening Pornografi. Seluruh hak cipta dilindungi.
            </footer>
        </div>
    )
}

export default App
