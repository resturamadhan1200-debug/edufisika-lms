package id.edufisika.lms

import android.annotation.SuppressLint
import android.app.DownloadManager
import android.content.Context
import android.content.Intent
import android.content.SharedPreferences
import android.net.ConnectivityManager
import android.net.NetworkCapabilities
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.os.Environment
import android.view.View
import android.webkit.*
import android.widget.EditText
import android.widget.Toast
import androidx.activity.OnBackPressedCallback
import androidx.activity.result.contract.ActivityResultContracts
import androidx.appcompat.app.AlertDialog
import androidx.appcompat.app.AppCompatActivity
import id.edufisika.lms.databinding.ActivityMainBinding

class MainActivity : AppCompatActivity() {

    private lateinit var binding: ActivityMainBinding
    private lateinit var prefs: SharedPreferences
    private var fileUploadCallback: ValueCallback<Array<Uri>>? = null

    // Register activity result for file upload (PDF/Video) in Teacher Studio
    private val fileChooserLauncher = registerForActivityResult(
        ActivityResultContracts.StartActivityForResult()
    ) { result ->
        if (fileUploadCallback != null) {
            val results: Array<Uri>? = if (result.resultCode == RESULT_OK && result.data != null) {
                val data = result.data
                if (data?.clipData != null) {
                    val count = data.clipData!!.itemCount
                    Array(count) { i -> data.clipData!!.getItemAt(i).uri }
                } else if (data?.data != null) {
                    arrayOf(data.data!!)
                } else {
                    null
                }
            } else {
                null
            }
            fileUploadCallback?.onReceiveValue(results)
            fileUploadCallback = null
        }
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityMainBinding.inflate(layoutInflater)
        setContentView(binding.root)

        prefs = getSharedPreferences("edufisika_prefs", Context.MODE_PRIVATE)

        setupBackNavigation()
        setupWebView()
        setupSwipeRefresh()
        setupErrorActions()

        loadLmsUrl()
    }

    private fun getCurrentServerUrl(): String {
        return prefs.getString("server_url", getString(R.string.default_server_url))
            ?: getString(R.string.default_server_url)
    }

    private fun setServerUrl(newUrl: String) {
        var cleanUrl = newUrl.trim()
        if (!cleanUrl.startsWith("http://") && !cleanUrl.startsWith("https://")) {
            cleanUrl = "http://$cleanUrl"
        }
        prefs.edit().putString("server_url", cleanUrl).apply()
        loadLmsUrl()
    }

    @SuppressLint("SetJavaScriptEnabled")
    private fun setupWebView() {
        val webSettings = binding.webView.settings
        webSettings.javaScriptEnabled = true
        webSettings.domStorageEnabled = true
        webSettings.databaseEnabled = true
        webSettings.allowFileAccess = true
        webSettings.allowContentAccess = true
        webSettings.loadWithOverviewMode = true
        webSettings.useWideViewPort = true
        webSettings.cacheMode = WebSettings.LOAD_DEFAULT
        webSettings.mixedContentMode = WebSettings.MIXED_CONTENT_ALWAYS_ALLOW
        webSettings.userAgentString = "${webSettings.userAgentString} EDUfisikaAndroid/1.0"

        binding.webView.addJavascriptInterface(WebAppInterface(this), "AndroidNative")

        // Handle File Chooser for PDF & Video Upload
        binding.webView.webChromeClient = object : WebChromeClient() {
            override fun onProgressChanged(view: WebView?, newProgress: Int) {
                if (newProgress < 100) {
                    binding.progressBar.visibility = View.VISIBLE
                    binding.progressBar.progress = newProgress
                } else {
                    binding.progressBar.visibility = View.GONE
                    binding.swipeRefreshLayout.isRefreshing = false
                }
            }

            override fun onShowFileChooser(
                webView: WebView?,
                filePathCallback: ValueCallback<Array<Uri>>?,
                fileChooserParams: FileChooserParams?
            ): Boolean {
                fileUploadCallback?.onReceiveValue(null)
                fileUploadCallback = filePathCallback

                val intent = fileChooserParams?.createIntent() ?: Intent(Intent.ACTION_GET_CONTENT).apply {
                    type = "*/*"
                    addCategory(Intent.CATEGORY_OPENABLE)
                }

                try {
                    fileChooserLauncher.launch(intent)
                } catch (e: Exception) {
                    fileUploadCallback = null
                    Toast.makeText(this@MainActivity, "Gagal membuka file manager", Toast.LENGTH_SHORT).show()
                    return false
                }
                return true
            }
        }

        // Handle Navigation and external protocols (WhatsApp, YouTube, Mail)
        binding.webView.webViewClient = object : WebViewClient() {
            override fun shouldOverrideUrlLoading(view: WebView?, request: WebResourceRequest?): Boolean {
                val url = request?.url?.toString() ?: return false

                // Direct WhatsApp link handling
                if (url.startsWith("https://wa.me") || url.startsWith("whatsapp://")) {
                    try {
                        val waIntent = Intent(Intent.ACTION_VIEW, Uri.parse(url))
                        startActivity(waIntent)
                        return true
                    } catch (e: Exception) {
                        Toast.makeText(this@MainActivity, "Aplikasi WhatsApp tidak terpasang", Toast.LENGTH_SHORT).show()
                    }
                }

                // Mailto / Tel
                if (url.startsWith("mailto:") || url.startsWith("tel:")) {
                    try {
                        startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(url)))
                        return true
                    } catch (e: Exception) {
                        // ignore
                    }
                }

                return false
            }

            override fun onReceivedError(view: WebView?, request: WebResourceRequest?, error: WebResourceError?) {
                if (request?.isForMainFrame == true) {
                    showErrorLayout()
                }
            }

            override fun onPageFinished(view: WebView?, url: String?) {
                binding.swipeRefreshLayout.isRefreshing = false
                hideErrorLayout()
            }
        }

        // Handle Download of PDF Modules & Reports
        binding.webView.setDownloadListener { url, userAgent, contentDisposition, mimetype, _ ->
            try {
                val request = DownloadManager.Request(Uri.parse(url)).apply {
                    setMimeType(mimetype)
                    addRequestHeader("User-Agent", userAgent)
                    setDescription("Mengunduh dokumen dari EDUfisika LMS")
                    setTitle(URLUtil.guessFileName(url, contentDisposition, mimetype))
                    setNotificationVisibility(DownloadManager.Request.VISIBILITY_VISIBLE_NOTIFY_COMPLETED)
                    setDestinationInExternalPublicDir(
                        Environment.DIRECTORY_DOWNLOADS,
                        URLUtil.guessFileName(url, contentDisposition, mimetype)
                    )
                }
                val dm = getSystemService(Context.DOWNLOAD_SERVICE) as DownloadManager
                dm.enqueue(request)
                Toast.makeText(this, "Unduhan dimulai. Cek panel notifikasi.", Toast.LENGTH_SHORT).show()
            } catch (e: Exception) {
                // Fallback to external browser
                val browserIntent = Intent(Intent.ACTION_VIEW, Uri.parse(url))
                startActivity(browserIntent)
            }
        }
    }

    private fun setupSwipeRefresh() {
        binding.swipeRefreshLayout.setColorSchemeResources(
            R.color.primary_navy,
            R.color.accent_gold,
            R.color.accent_sky
        )
        binding.swipeRefreshLayout.setOnRefreshListener {
            binding.webView.reload()
        }
    }

    private fun setupBackNavigation() {
        onBackPressedDispatcher.addCallback(this, object : OnBackPressedCallback(true) {
            private var lastBackPressedTime: Long = 0

            override fun handleOnBackPressed() {
                if (binding.webView.canGoBack()) {
                    binding.webView.goBack()
                } else {
                    val currentTime = System.currentTimeMillis()
                    if (currentTime - lastBackPressedTime < 2000) {
                        finish()
                    } else {
                        lastBackPressedTime = currentTime
                        Toast.makeText(this@MainActivity, "Tekan sekali lagi untuk keluar", Toast.LENGTH_SHORT).show()
                    }
                }
            }
        })
    }

    private fun setupErrorActions() {
        binding.btnRetry.setOnClickListener {
            hideErrorLayout()
            loadLmsUrl()
        }

        binding.btnChangeIp.setOnClickListener {
            showChangeIpDialog()
        }
    }

    private fun showChangeIpDialog() {
        val input = EditText(this).apply {
            setText(getCurrentServerUrl())
            setSelection(text.length)
        }

        AlertDialog.Builder(this)
            .setTitle(R.string.dialog_ip_title)
            .setMessage(R.string.dialog_ip_hint)
            .setView(input)
            .setPositiveButton("Simpan & Hubungkan") { _, _ ->
                val newUrl = input.text.toString()
                if (newUrl.isNotBlank()) {
                    setServerUrl(newUrl)
                }
            }
            .setNegativeButton("Batal", null)
            .show()
    }

    private fun loadLmsUrl() {
        val targetUrl = getCurrentServerUrl()
        binding.tvCurrentUrl.text = targetUrl

        if (!isNetworkAvailable()) {
            showErrorLayout()
            return
        }

        binding.webView.loadUrl(targetUrl)
    }

    private fun showErrorLayout() {
        binding.layoutError.visibility = View.VISIBLE
        binding.swipeRefreshLayout.visibility = View.GONE
        binding.progressBar.visibility = View.GONE
    }

    private fun hideErrorLayout() {
        binding.layoutError.visibility = View.GONE
        binding.swipeRefreshLayout.visibility = View.VISIBLE
    }

    private fun isNetworkAvailable(): Boolean {
        val cm = getSystemService(Context.CONNECTIVITY_SERVICE) as ConnectivityManager
        val network = cm.activeNetwork ?: return false
        val capabilities = cm.getNetworkCapabilities(network) ?: return false
        return capabilities.hasCapability(NetworkCapabilities.NET_CAPABILITY_INTERNET)
    }
}
